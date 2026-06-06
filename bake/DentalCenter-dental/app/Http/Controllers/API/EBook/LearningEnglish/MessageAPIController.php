<?php

namespace App\Http\Controllers\API\EBook\LearningEnglish;

use App\Http\Controllers\AppBaseController;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use OpenAI;

class MessageAPIController extends AppBaseController
{
    public function store(Request $request, $conversationId)
    {
        $user = auth('api-student')->user();
        $conversation = Conversation::where('id', $conversationId)
            ->where('student_id', $user->id)
            ->firstOrFail();

        // صلاحية: مميز فقط
        /*if (!$user->is_premium) {
            return $this->sendError('Premium plan required', 403);
        }*/

        // إعادة الضبط اليومي إذا لزم
        $this->resetDailyIfNeeded($user);
        if ($user->daily_voice_minutes >= 15) {
            return $this->sendError('Daily voice limit reached', 429);
        }

        $validated = $request->validate([
            'text' => 'required|string',
        ]);
        $userText = $validated['text'];

        // حفظ رسالة المستخدم
        Message::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'text' => $userText
        ]);

        // جلب آخر 10 رسائل للسياق
        $history = Message::where('conversation_id', $conversation->id)
            ->orderBy('id', 'desc')
            ->take(10)
            ->get()
            ->reverse()
            ->map(fn($m) => [
                'role' => $m->role,
                'content' => $m->text,
            ])->toArray();

        array_unshift($history, [
            'role' => 'system',
            'content' => 'You are Dorosak AI English tutor. Be helpful, concise, and correct mistakes politely.',
        ]);

        // مناداة OpenAI
       /* $response = OpenAI::chat()->create([
            'model' => config('openai.model'),
            'messages' => $history,
            'temperature' => 0.5,
        ]);*/

        $client = OpenAI::client(env('OPENAI_API_KEY'));

        $response = $client->chat()->create([
            'model' => config('openai.model', 'gpt-4o-mini'),
            'messages' => $history,
            'temperature' => 0.5,
        ]);

        $assistantText = $response->choices[0]->message->content ?? 'Sorry, no response.';

        // حفظ رد المساعد
        Message::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'text' => $assistantText
        ]);

        // زيادة عداد الاستخدام اليومي (مثال: زيادة بدقيقة واحدة)
        $user->daily_voice_minutes += 1;
        $user->save();

        return $this->sendResponse(
            ['reply' => $assistantText],
            __('lang.api.retrieved', ['model' => __('messages.plural')])
        );
    }

    protected function resetDailyIfNeeded($user)
    {
        if (!$user->last_voice_reset_at || $user->last_voice_reset_at->lt(now()->startOfDay())) {
            $user->daily_voice_minutes = 0;
            $user->last_voice_reset_at = now();
            $user->save();
        }
    }
}
