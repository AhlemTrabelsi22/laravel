<?php

namespace App\Mail;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAnswerNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $question;
    public $answer;

    public function __construct(Question $question, Answer $answer)
    {
        $this->question = $question;
        $this->answer = $answer;
    }

    public function build()
    {
        return $this->subject('New Answer to Your Question: ' . $this->question->title)
                    ->view('emails.new-answer')
                    ->with([
                        'question' => $this->question,
                        'answer' => $this->answer,
                        'user' => $this->question->user,
                    ]);
    }
}