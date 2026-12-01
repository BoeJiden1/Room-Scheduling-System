<?php

namespace App\Enums;

enum RoomType: string
{
    case CLASSROOM = 'classroom';
    case LECTURE_HALL = 'lecture_hall';
    case LABORATORY = 'laboratory';
    case COMPUTER_LAB = 'computer_lab';
    case CONFERENCE_ROOM = 'conference_room';
    case SEMINAR_ROOM = 'seminar_room';
    case AUDITORIUM = 'auditorium';
    case STUDIO = 'studio';
    case OTHER = 'other';

    /**
     * Get human-readable label for the room type.
     */
    public function label(): string
    {
        return match ($this) {
            self::CLASSROOM => 'Classroom',
            self::LECTURE_HALL => 'Lecture Hall',
            self::LABORATORY => 'Laboratory',
            self::COMPUTER_LAB => 'Computer Lab',
            self::CONFERENCE_ROOM => 'Conference Room',
            self::SEMINAR_ROOM => 'Seminar Room',
            self::AUDITORIUM => 'Auditorium',
            self::STUDIO => 'Studio',
            self::OTHER => 'Other',
        };
    }

    /**
     * Get all room types as an array for select options.
     * 
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $type) => [$type->value => $type->label()])
            ->toArray();
    }

    /**
     * Get all room type values.
     * 
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get label from a string value (for display in views).
     */
    public static function labelFrom(?string $value): string
    {
        if (!$value) {
            return 'Unknown';
        }

        $type = self::tryFrom($value);
        
        return $type?->label() ?? ucfirst(str_replace('_', ' ', $value));
    }
}
