<?php
include('dbcon.php');
if (isset($_POST['delete_question'])){
$id=$_POST['selector'];
$N = count($id);
for($i=0; $i < $N; $i++)
{
	$result = mysqli_query($conn,"DELETE FROM feedbackQuestions where fq_id='$id[$i]'");
}
header("location: feedback_questions.php");
}
?>