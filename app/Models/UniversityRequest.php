<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UniversityRequest extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'university_requests';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        // University Information
        'college_name',
        'short_name',
        'logo',
        'university_type',
        'website',
        'established_year',
        
        // Contact Person Information
        'contact_person_name',
        'contact_person_designation',
        'contact_email',
        'contact_phone',
        
        // Location Information
        'country',
        'state',
        'city',
        'address',
        'pincode',
        
        // Additional Information
        'student_count',
        'message',
        
        // Request Status
        'status',
		'remark',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
        'college_id',
        
        // Security
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'established_year' => 'integer',
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * University type constants
     */
    const TYPE_PUBLIC = 'public';
    const TYPE_PRIVATE = 'private';
    const TYPE_DEEMED = 'deemed';
    const TYPE_AUTONOMOUS = 'autonomous';

    /**
     * Student count constants
     */
    const STUDENTS_LESS_THAN_1000 = 'less_than_1000';
    const STUDENTS_1000_5000 = '1000_5000';
    const STUDENTS_5000_10000 = '5000_10000';
    const STUDENTS_10000_25000 = '10000_25000';
    const STUDENTS_MORE_THAN_25000 = 'more_than_25000';

    /* ========== RELATIONSHIPS ========== */

    /**
     * Get the admin who reviewed this request
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the college created from this request
     */
    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class, 'college_id');
    }

    /* ========== SCOPES ========== */

    /**
     * Scope for pending requests
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for approved requests
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope for rejected requests
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Scope for filtering by university type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('university_type', $type);
    }

    /**
     * Scope for searching
     */
    public function scopeSearch($query, ?string $search)
    {
        if (!$search) return $query;

        return $query->where(function ($q) use ($search) {
            $q->where('college_name', 'LIKE', "%{$search}%")
              ->orWhere('short_name', 'LIKE', "%{$search}%")
              ->orWhere('contact_email', 'LIKE', "%{$search}%")
              ->orWhere('contact_person_name', 'LIKE', "%{$search}%")
              ->orWhere('city', 'LIKE', "%{$search}%");
        });
    }

    /* ========== ACCESSORS ========== */

    /**
     * Get full logo URL
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) {
            return null;
        }

        // If already full URL
        if (filter_var($this->logo, FILTER_VALIDATE_URL)) {
            return $this->logo;
        }

        return asset('public/'.$this->logo);
    }

    /**
     * Get formatted university type
     */
    public function getUniversityTypeFormattedAttribute(): string
    {
        return ucfirst($this->university_type);
    }

    /**
     * Get formatted student count
     */
    public function getStudentCountFormattedAttribute(): ?string
    {
        $labels = [
            'less_than_1000' => 'Less than 1,000',
            '1000_5000' => '1,000 - 5,000',
            '5000_10000' => '5,000 - 10,000',
            '10000_25000' => '10,000 - 25,000',
            'more_than_25000' => 'More than 25,000',
        ];

        return $labels[$this->student_count] ?? null;
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'badge-warning',
            self::STATUS_APPROVED => 'badge-success',
            self::STATUS_REJECTED => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }

    /**
     * Get full address
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->state,
            $this->country,
            $this->pincode,
        ]);

        return implode(', ', $parts);
    }

    /* ========== HELPER METHODS ========== */

    /**
     * Check if request is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if request is approved
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if request is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Approve the request
     */
    public function approve(int $adminId, ?string $notes = null, ?string $remark = null, ?int $collegeId = null): bool
    {
        return $this->update([
            'status' => self::STATUS_APPROVED,
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
            'remark' => $remark,
            'college_id' => $collegeId,
        ]);
    }

    /**
     * Reject the request
     */
    public function reject(int $adminId, ?string $notes = null, ?string$remark = null): bool
    {
        return $this->update([
            'status' => self::STATUS_REJECTED,
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
            'remark' => $remark,
        ]);
    }

    /**
     * Create a college from this request
     */
    public function createCollege(): ?College
    {
        if (!$this->isPending() && !$this->isApproved()) {
            return null;
        }

        $college = College::create([
            'college_name' => $this->college_name,
            'short_name' => $this->short_name,
            'logo' => $this->logo,
            'university_type' => $this->university_type,
            'website' => $this->website,
            'established_year' => $this->established_year,
            'contact_person_name' => $this->contact_person_name,
            'contact_person_designation' => $this->contact_person_designation,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
            'country' => $this->country,
            'state' => $this->state,
            'city' => $this->city,
            'address' => $this->address,
            'pincode' => $this->pincode,
            'student_count' => $this->student_count,
            'status' => 'active',
        ]);

        // Update this request with the college ID
        $this->update(['college_id' => $college->id]);

        return $college;
    }

    /**
     * Get all university types
     */
    public static function getUniversityTypes(): array
    {
        return [
            self::TYPE_PUBLIC => 'Public',
            self::TYPE_PRIVATE => 'Private',
            self::TYPE_DEEMED => 'Deemed',
            self::TYPE_AUTONOMOUS => 'Autonomous',
        ];
    }

    /**
     * Get all student count options
     */
    public static function getStudentCountOptions(): array
    {
        return [
            self::STUDENTS_LESS_THAN_1000 => 'Less than 1,000',
            self::STUDENTS_1000_5000 => '1,000 - 5,000',
            self::STUDENTS_5000_10000 => '5,000 - 10,000',
            self::STUDENTS_10000_25000 => '10,000 - 25,000',
            self::STUDENTS_MORE_THAN_25000 => 'More than 25,000',
        ];
    }

    /**
     * Get all statuses
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }
}