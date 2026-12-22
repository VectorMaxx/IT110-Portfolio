<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string $category
 * @property string|null $project_url
 * @property string|null $technologies
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'description', 'category', 'project_url', 'technologies'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * The categories a project can belong to.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Web App',
        'Mobile App',
        'Desktop App',
        'Game',
        'UI/UX Design',
        'Other',
    ];
}
