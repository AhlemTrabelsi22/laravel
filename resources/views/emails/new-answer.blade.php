<h1>New Answer to Your Question</h1>
<p>Hi {{ $user->name }},</p>
<p>Your question "{{ $question->title }}" has a new answer!</p>
<p><strong>Answer by {{ $answer->user->name }}:</strong></p>
<p>{{ $answer->body }}</p>
<p><a href="{{ route('front.questions.show', $question) }}">View Question</a></p>
<p>Thanks,<br>The Waste2Product Team</p>