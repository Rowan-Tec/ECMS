<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learners', function (Blueprint $table) {
            $table->foreignId('registration_application_id')
                ->nullable()
                ->constrained('registration_applications')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('learners', function (Blueprint $table) {
            $table->dropConstrainedForeignId(
                'registration_application_id'
            );
        });
    }
    
};

class Learner extends Model
{
    protected $fillable = [
        'registration_application_id',
        'user_id',
        'parent_profile_id',
        'grade_id',
        'full_name',
        'school_name',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parentProfile(): BelongsTo
    {
        return $this->belongsTo(ParentProfile::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }
    public function registrationApplication(): BelongsTo
{
    return $this->belongsTo(RegistrationApplication::class);
}

}