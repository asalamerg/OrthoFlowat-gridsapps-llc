<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Section;
use App\Http\Resources\SectionResource;


class Page extends Model implements TranslatableContract
{
    use HasFactory,SoftDeletes,Translatable;
    protected $guarded = [];
    protected $hidden = ['created_at','updated_at'];
    public $translationModel = PageTranslation::class;
    protected $with = ['translations'];
    protected $translatedAttributes = ['name','breadcrumb_title','breadcrumb_subtitle','description','meta_keywords','meta_description'];
    protected $appends = ['related_sections'];

    public static $rules = [
        'name' => 'required|string',
        'breadcrumb_title' => 'required|string',
        'breadcrumb_subtitle' => 'required|string',
        'status' => 'required'
    ];
    public function scopeStatus($q){
        return $q->where('status',true);
    }
    public function getStatus(){
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }


    /**
     * Appended attribute to get all related sections
     */
    public function getRelatedSectionsAttribute()
    {
        $sections = Section::all();

        $filtered = $sections->filter(function ($section) {
            $items = json_decode($section->value, true);
            if (!is_array($items)) return false;

            foreach ($items as $item) {
                if (isset($item['page_id']) && $item['page_id'] == $this->id) {
                    return true;
                }
            }

            return false;
        })->values(); // reset array keys

        return SectionResource::collection($filtered);
    }
}
