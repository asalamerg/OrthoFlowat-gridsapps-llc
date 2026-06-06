<?php

namespace App\Http\Controllers\API\EBook\LearningEnglish;

use App\Http\Controllers\AppBaseController;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationAPIController extends AppBaseController
{
    public function start(Request $request)
    {
        $conversation = Conversation::create([
            'student_id' => auth('api-student')->id()
        ]);
        return $this->sendResponse(
            ['conversation_id' => $conversation->id],
            __('lang.api.retrieved', ['model' => __('conversations.plural')])
        );
    }

    public function show($id)
    {
        $conversation = Conversation::with('messages')->findOrFail($id);
        return $this->sendResponse(
            $conversation,
            __('lang.api.retrieved', ['model' => __('conversations.plural')])
        );
    }
}
