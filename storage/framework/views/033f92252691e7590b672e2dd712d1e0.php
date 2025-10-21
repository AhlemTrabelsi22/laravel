<h1>Your Answer Got a Like!</h1>
<p>Hi <?php echo e($user->name); ?>,</p>
<p>Your answer to "<?php echo e($answer->question->title); ?>" received a like!</p>
<p><strong>Your Answer:</strong></p>
<p><?php echo e($answer->body); ?></p>
<p><a href="<?php echo e(route('front.questions.show', $answer->question)); ?>">View Question</a></p>
<p>Thanks,<br>The Waste2Product Team</p><?php /**PATH D:\code\esprit\AWA\week 1\Laravel5TWIN6\resources\views/emails/answer-like.blade.php ENDPATH**/ ?>