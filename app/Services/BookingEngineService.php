<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Customer;
use App\Models\PaymentTransaction;
use App\Models\SlotLock;
use App\Models\SystemLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use RuntimeException;

class BookingEngineService
{
    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', trim($phone)) ?? '';
        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }
        return $digits;
    }

    public function registerCustomer(string $name, string $phone, string $password): Customer
    {
        $name = trim($name);
        $normalizedPhone = $this->normalizePhone($phone);

        if (mb_strlen($name) < 2) {
            throw new InvalidArgumentException('Nama lengkap minimal 2 karakter.');
        }
        if (strlen($normalizedPhone) < 8 || strlen($normalizedPhone) > 15) {
            throw new InvalidArgumentException('Nomor WhatsApp tidak valid (8-15 digit).');
        }
        if (strlen($password) < 6) {
            throw new InvalidArgumentException('Password minimal 6 karakter.');
        }

        if (Customer::where('phone_number', $normalizedPhone)->exists()) {
            throw new RuntimeException('Nomor WhatsApp sudah terdaftar. Silakan login.');
        }

        return Customer::create([
            'name' => $name,
            'phone_number' => $normalizedPhone,
            'password' => Hash::make($password),
        ]);
    }

    public function authenticateCustomer(string $phone, string $password): Customer
    {
        $normalizedPhone = $this->normalizePhone($phone);
        if ($normalizedPhone === '' || $password === '') {
            throw new InvalidArgumentException('Nomor WhatsApp dan password wajib diisi.');
        }

        $customer = Customer::where('phone_number', $normalizedPhone)->first();
        if (!$customer || !Hash::check($password, $customer->password)) {
            throw new RuntimeException('Nomor WhatsApp atau password salah.');
        }

        return $customer;
    }

    public function cleanExpiredLocks(): int
    {
        return SlotLock::where('expires_at', '<=', now())->delete();
    }

    public function getCourts(): array
    {
        return Court::where('is_active', true)
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public function getDaySchedule(int $courtId, string $date): array
    {
        $this->cleanExpiredLocks();

        $court = Court::find($courtId);
        if (!$court) {
            throw new InvalidArgumentException("Lapangan dengan ID {$courtId} tidak ditemukan.");
        }

        $bookings = Booking::where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('status', '!=', 'CANCELLED')
            ->get(['slot_hour', 'total_price', 'status'])
            ->keyBy('slot_hour');

        $locks = SlotLock::where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('expires_at', '>', now())
            ->get(['slot_hour', 'locked_by', 'expires_at'])
            ->keyBy('slot_hour');

        $startHour = (int) config('futsal.operating_hour_start', 8);
        $endHour = (int) config('futsal.operating_hour_end', 24);
        $peakHour = (int) config('futsal.peak_hour_start', 15);
        $nowTs = time();

        $slots = [];
        for ($h = $startHour; $h < $endHour; $h++) {
            $isPeak = ($h >= $peakHour);
            $rate = $isPeak ? (float) $court->peak_rate : (float) $court->off_peak_rate;
            $timeLabel = sprintf('%02d:00 - %02d:00', $h, $h + 1);

            if ($bookings->has($h)) {
                $b = $bookings->get($h);
                $slots[] = [
                    'hour' => $h,
                    'timeLabel' => $timeLabel,
                    'status' => 'BOOKED',
                    'price' => (float) $b->total_price,
                    'booking' => [
                        'status' => $b->status,
                    ],
                ];
            } elseif ($locks->has($h)) {
                $l = $locks->get($h);
                $remainingSeconds = max(0, $l->expires_at->getTimestamp() - $nowTs);
                $slots[] = [
                    'hour' => $h,
                    'timeLabel' => $timeLabel,
                    'status' => 'LOCKED',
                    'price' => $rate,
                    'lock' => [
                        'lockedBy' => $l->locked_by,
                        'remainingSeconds' => $remainingSeconds,
                        'slotKey' => "{$courtId}_{$date}_{$h}",
                    ],
                ];
            } else {
                $slots[] = [
                    'hour' => $h,
                    'timeLabel' => $timeLabel,
                    'status' => 'AVAILABLE',
                    'price' => $rate,
                    'isPeak' => $isPeak,
                ];
            }
        }

        return [
            'court' => $court->toArray(),
            'date' => $date,
            'slots' => $slots,
        ];
    }

    public function getDaysSlotSummary(int $courtId, array $dates): array
    {
        $this->cleanExpiredLocks();

        $startHour = (int) config('futsal.operating_hour_start', 8);
        $endHour = (int) config('futsal.operating_hour_end', 24);
        $totalDailySlots = $endHour - $startHour;

        $result = [];
        foreach ($dates as $date) {
            $bookedCount = Booking::where('court_id', $courtId)
                ->where('booking_date', $date)
                ->where('status', '!=', 'CANCELLED')
                ->count();

            $lockedCount = SlotLock::where('court_id', $courtId)
                ->where('booking_date', $date)
                ->where('expires_at', '>', now())
                ->count();

            $avail = max(0, $totalDailySlots - $bookedCount - $lockedCount);
            $result[$date] = [
                'total' => $totalDailySlots,
                'available' => $avail,
                'booked' => $bookedCount,
                'locked' => $lockedCount,
            ];
        }

        return $result;
    }

    public function acquireLock(int $courtId, string $date, int $hour, string $clientToken): array
    {
        $this->cleanExpiredLocks();

        $startHour = (int) config('futsal.operating_hour_start', 8);
        $endHour = (int) config('futsal.operating_hour_end', 24);
        if ($hour < $startHour || $hour >= $endHour) {
            throw new InvalidArgumentException('Jam di luar rentang operasional.');
        }

        $ttlSeconds = (int) config('futsal.slot_lock_ttl_seconds', 300);
        $peakHour = (int) config('futsal.peak_hour_start', 15);
        $paymentPct = (float) config('futsal.payment_percentage', 1.00);

        return DB::transaction(function () use ($courtId, $date, $hour, $clientToken, $ttlSeconds, $peakHour, $paymentPct) {
            $existingBook = Booking::where('court_id', $courtId)
                ->where('booking_date', $date)
                ->where('slot_hour', $hour)
                ->where('status', '!=', 'CANCELLED')
                ->lockForUpdate()
                ->first();

            if ($existingBook) {
                return [
                    'success' => false,
                    'statusCode' => 409,
                    'message' => "Slot ini telah selesai dipesan oleh {$existingBook->customer_name}.",
                ];
            }

            $currentLock = SlotLock::where('court_id', $courtId)
                ->where('booking_date', $date)
                ->where('slot_hour', $hour)
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if ($currentLock && $currentLock->locked_by !== $clientToken) {
                $remainingSeconds = max(0, $currentLock->expires_at->getTimestamp() - time());
                return [
                    'success' => false,
                    'statusCode' => 409,
                    'message' => "RACE CONDITION: Slot sedang dikunci oleh pengguna lain! Sisa waktu kunci: {$remainingSeconds} detik.",
                ];
            }

            $expiresAt = now()->addSeconds($ttlSeconds);
            DB::table('slot_locks')->upsert(
                [
                    [
                        'court_id' => $courtId,
                        'booking_date' => $date,
                        'slot_hour' => $hour,
                        'locked_by' => $clientToken,
                        'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
                        'created_at' => now()->format('Y-m-d H:i:s'),
                    ],
                ],
                ['court_id', 'booking_date', 'slot_hour'],
                ['locked_by', 'expires_at']
            );

            $court = Court::findOrFail($courtId);
            $rate = ($hour >= $peakHour) ? (float) $court->peak_rate : (float) $court->off_peak_rate;

            return [
                'success' => true,
                'statusCode' => 200,
                'lock' => [
                    'courtId' => $courtId,
                    'courtName' => $court->name,
                    'date' => $date,
                    'hour' => $hour,
                    'timeLabel' => sprintf('%02d:00 - %02d:00', $hour, $hour + 1),
                    'totalPrice' => $rate,
                    'payAmount' => $rate * $paymentPct,
                    'lockedBy' => $clientToken,
                    'remainingSeconds' => $ttlSeconds,
                ],
            ];
        });
    }

    public function releaseLock(int $courtId, string $date, int $hour, string $clientToken): bool
    {
        $deleted = SlotLock::where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('slot_hour', $hour)
            ->where(function ($query) use ($clientToken) {
                $query->where('locked_by', $clientToken)
                    ->orWhere('expires_at', '<=', now());
            })
            ->delete();

        return $deleted > 0;
    }

    public function confirmOnlinePayment(
        int $courtId,
        string $date,
        int $hour,
        string $customerName,
        string $phone,
        string $clientToken,
        string $paymentMethod = 'QRIS',
        ?int $customerId = null
    ): array {
        $peakHour = (int) config('futsal.peak_hour_start', 15);
        $paymentPct = (float) config('futsal.payment_percentage', 1.00);

        return DB::transaction(function () use (
            $courtId,
            $date,
            $hour,
            $customerName,
            $phone,
            $clientToken,
            $paymentMethod,
            $customerId,
            $peakHour,
            $paymentPct
        ) {
            $lock = SlotLock::where('court_id', $courtId)
                ->where('booking_date', $date)
                ->where('slot_hour', $hour)
                ->where('locked_by', $clientToken)
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (!$lock) {
                throw new RuntimeException('Batas waktu kunci 5 menit telah habis atau slot telah dilepas!');
            }

            $court = Court::findOrFail($courtId);
            $totalPrice = ($hour >= $peakHour) ? (float) $court->peak_rate : (float) $court->off_peak_rate;
            $paidAmount = $totalPrice * $paymentPct;

            $bookingCode = sprintf('FUT-%s-%02d-%04d', str_replace('-', '', $date), $hour, random_int(1000, 9999));

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'customer_id' => $customerId,
                'court_id' => $courtId,
                'customer_name' => $customerName,
                'phone_number' => $phone,
                'booking_date' => $date,
                'slot_hour' => $hour,
                'total_price' => $totalPrice,
                'paid_amount' => $paidAmount,
                'status' => 'SETTLED',
            ]);

            $trxRef = 'PAY-FULL-' . date('YmdHis') . '-' . random_int(100, 999);
            PaymentTransaction::create([
                'booking_id' => $booking->id,
                'transaction_ref' => $trxRef,
                'payment_type' => 'FULL_ONLINE',
                'amount' => $paidAmount,
                'payment_method' => $paymentMethod,
                'paid_at' => now(),
            ]);

            SlotLock::where('court_id', $courtId)
                ->where('booking_date', $date)
                ->where('slot_hour', $hour)
                ->delete();

            SystemLog::create([
                'node_name' => 'Node A (Booking)',
                'event_type' => 'PAYMENT_SETTLED',
                'reference_code' => $bookingCode,
                'message' => "Booking {$bookingCode} berhasil dibuat & dilunasi untuk '{$customerName}'. Total Rp " . number_format($paidAmount) . " ({$paymentMethod}).",
                'logged_at' => now(),
            ]);

            return [
                'success' => true,
                'bookingCode' => $bookingCode,
                'bookingId' => $booking->id,
                'customerName' => $customerName,
                'phoneNumber' => $phone,
                'courtId' => $courtId,
                'courtName' => $court->name,
                'date' => $date,
                'hour' => $hour,
                'timeLabel' => sprintf('%02d:00 - %02d:00', $hour, $hour + 1),
                'totalPrice' => $totalPrice,
                'paidAmount' => $paidAmount,
                'status' => 'SETTLED',
                'paymentMethod' => $paymentMethod,
            ];
        });
    }

    public function getTicketByCode(string $code): ?array
    {
        $booking = Booking::with(['court', 'paymentTransactions' => function ($q) {
            $q->orderBy('id', 'asc');
        }])->where('booking_code', $code)->first();

        if (!$booking) {
            return null;
        }

        $firstPayment = $booking->paymentTransactions->first();

        return [
            'id' => $booking->id,
            'booking_code' => $booking->booking_code,
            'customer_id' => $booking->customer_id,
            'court_id' => $booking->court_id,
            'court_name' => $booking->court?->name ?? '',
            'court_type' => $booking->court?->type ?? '',
            'customer_name' => $booking->customer_name,
            'phone_number' => $booking->phone_number,
            'booking_date' => $booking->booking_date,
            'slot_hour' => $booking->slot_hour,
            'total_price' => (float) $booking->total_price,
            'paid_amount' => (float) $booking->paid_amount,
            'status' => $booking->status,
            'payment_method' => $firstPayment?->payment_method,
        ];
    }

    public function getCustomerBookings(int $customerId): array
    {
        return Booking::with(['court', 'paymentTransactions' => function ($q) {
            $q->orderBy('id', 'asc');
        }])
            ->where('customer_id', $customerId)
            ->orderBy('booking_date', 'desc')
            ->orderBy('slot_hour', 'desc')
            ->limit(50)
            ->get()
            ->map(function (Booking $b) {
                $firstPayment = $b->paymentTransactions->first();
                return [
                    'id' => $b->id,
                    'booking_code' => $b->booking_code,
                    'court_id' => $b->court_id,
                    'court_name' => $b->court?->name ?? '',
                    'court_type' => $b->court?->type ?? '',
                    'customer_name' => $b->customer_name,
                    'phone_number' => $b->phone_number,
                    'booking_date' => $b->booking_date,
                    'slot_hour' => $b->slot_hour,
                    'total_price' => (float) $b->total_price,
                    'paid_amount' => (float) $b->paid_amount,
                    'status' => $b->status,
                    'payment_method' => $firstPayment?->payment_method,
                ];
            })
            ->toArray();
    }
}
