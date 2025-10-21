<?php

namespace App\Mail;

use App\Models\Answer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AnswerLikeNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $answer;

    public function __construct(Answer $answer)
    {
        $this->answer = $answer;
    }

    public function build()
    {
        return $this->subject('Your Answer Got a Like on ' . $this->answer->question->title)
                    ->view('emails.answer-like')
                    ->with([
                        'answer' => $this->answer,
                        'user' => $this->answer->user,
                    ]);
    }
}