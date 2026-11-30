@if(!empty($custom_mail_title))
<h3>{{$custom_mail_title}}</h3>
@endif
Recevied From {{$name}}.<br>
------------------------------------------------------
<br>
<br>
<strong>Name:</strong> {{$name}}<br>
<strong>Subject:</strong> {{$subject}}<br>
<strong>Message:</strong> <br>
<?php

    echo $user_message;
?>
<br>
<br>
------------------------------------------------------
