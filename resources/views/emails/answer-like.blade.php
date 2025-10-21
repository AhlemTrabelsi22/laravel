<h1>Your Answer Got a Like!</h1>
<p>Hi {{ $user->name }},</p>
<p>Your answer to "{{ $answer->question->title }}" received a like!</p>
<p><strong>Your Answer:</strong></p>
<p>{{ $answer->body }}</p>
<p><a href="{{ route('front.questions.show', $answer->question) }}">View Question</a></p>
<p>Thanks,<br>The Waste2Product Team</p>