<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use App\Models\{
    Blog,
    AudioBook,
    PodCast,
    SpeakLanguage,
    MainLesson,
    Category
};
use App\Http\Resources\LearningEnglish\AudioBookResource;
use App\Http\Resources\LearningEnglish\CategoryResource;
use App\Http\Resources\LearningEnglish\PodCastResource;
use App\Http\Resources\LearningEnglish\SpeakLanguageResource;
/*use App\Http\Resources\LearningEnglish{
    AudioBookResource,
    PodCastResource,
    SpeakLanguageResource,
    CategoryResource
};*/

class SearchController extends AppBaseController
{
    public function index(Request $request)
    {

        $q = $request->get('q', null);


        // كل المجموعات
        $data = [];

        // 📰 Blogs
        $blogs = Blog::status()
            ->whereTranslationLike('title', "%$q%")
            ->orWhereTranslationLike('description', "%$q%")
            ->paginate(5);
        $data['blogs'] = $blogs;

        // 🎧 AudioBooks
        $audio_books = AudioBook::status()
            ->whereTranslationLike('title', "%$q%")
            ->orWhereTranslationLike('description', "%$q%")
            ->paginate(5);
        $data['audio_books'] = AudioBookResource::collection($audio_books);

        // 🎙 Podcasts
        $podcasts = PodCast::status()
            ->whereTranslationLike('title', "%$q%")
            ->orWhereTranslationLike('description', "%$q%")
            ->paginate(5);
        $data['podcasts'] = PodCastResource::collection($podcasts);

        // 🗣 SpeakLanguages
        $speak_languages = SpeakLanguage::status()
            ->whereTranslationLike('title', "%$q%")
            ->orWhereTranslationLike('description', "%$q%")
            ->paginate(5);
        $data['speak_languages'] = SpeakLanguageResource::collection($speak_languages);

        // 📘 MainLessons
        $main_lessons = MainLesson::status()
            ->whereTranslationLike('title', "%$q%")
            ->orWhereTranslationLike('description', "%$q%")
            ->paginate(5);
        $data['main_lessons'] = $main_lessons;

        // 📂 Categories
        $categories = Category::status()
            ->whereTranslationLike('name', "%$q%")
            ->paginate(5);
        $data['categories'] = CategoryResource::collection($categories);

        // ✅ الرد النهائي
        return $this->sendResponse(
            $data,
            __('lang.api.retrieved', ['model' => __('search.plural')])
        );


    }
}
