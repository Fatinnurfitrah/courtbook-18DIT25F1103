<?php
/*
 * Full Name:           FATIN NURFITRAH BINTI ROSLAN
 * Student Reg. Number: 18DIT25F1103
 * Class:               DIT 4C
 * Track & Group:       Software
 * Course:              DFP40443 - Full Stack Web Development
 * Assessment:          Practical Work 1
 * Academic Session:    Session II : 2026/2027
 */

declare(strict_types=1);

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    /** @var array<int, array<string, mixed>> */
    private array $courts;

    /**
     * @param array<int, array<string, mixed>> $courts
     */
    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findCourtById(string $courtId): ?array
    {
        foreach ($this->courts as $court) {
            if ($court['id'] === $courtId) {
                return $court;
            }
        }
        return null;
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        $court = $this->findCourtById($courtId);
        if ($court === null) {
            throw new InvalidArgumentException("Invalid court ID: {$courtId}");
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Booking hours must be between 1 and 4.');
        }

        if (!preg_match('/^(\d{2}):00$/', $startTime, $matches)) {
            throw new InvalidArgumentException('Start time must be a full hour in HH:00 format.');
        }

        $startHour = (int)$matches[1];
        $endHour = $startHour + $hours;

        if ($startHour < 8 || $endHour > 22) {
            throw new InvalidArgumentException('Bookings must start from 08:00 and end by 22:00.');
        }

        $totalFee = 0.0;

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            if ($hour >= 17 && $hour < 22) {
                $totalFee += (float)$court['peakRate'];
            } else {
                $totalFee += (float)$court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}
