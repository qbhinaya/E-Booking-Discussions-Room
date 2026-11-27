<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Database\Factories\FacilityReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['room_id', 'facility_id', 'reported_by', 'description', 'status'])]
class FacilityReport extends Model
{
    /** @use HasFactory<FacilityReportFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    protected function code(): Attribute
    {
        return Attribute::get(
            fn (): string => sprintf('RPT-%03d', $this->id),
        );
    }
}
