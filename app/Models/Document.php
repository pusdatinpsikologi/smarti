<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Document extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['name', 'size', 'mime_type', 'original_file_name', 'file_path', 'created_by', 'updated_by'];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    public function receiver(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'document_users', 'uploader_id', 'receiver_id')
            ->using(DocumentUser::class)
            ->withTimestamps();
    }
}
