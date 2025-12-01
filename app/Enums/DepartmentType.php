<?php

namespace App\Enums;

enum DepartmentType: string
{
    case TECHNICAL = 'technical';
    case ACCOUNT = 'account';
    case PRODUCT = 'product';
    case GENERAL = 'general';
    case FEEDBACK = 'feedback';

    /**
     * Get the display name for the department
     */
    public function label(): string
    {
        return match($this) {
            self::TECHNICAL => 'Technical Issues',
            self::ACCOUNT => 'Account & Billing',
            self::PRODUCT => 'Product & Service',
            self::GENERAL => 'General Inquiry',
            self::FEEDBACK => 'Feedback & Suggestions',
        };
    }
}
