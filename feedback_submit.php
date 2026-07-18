<?php
include('dbcon.php');
include('session.php'); 
$subject_id =$_POST["subID"];
$student_id = $session_id;
$fb_year = $_POST["eduYear"];
// Loop through the POST data
foreach ($_POST as $key => $value) {
    // Extract question ID from the key (e.g., 'question_1')
    if (strpos($key, 'question_') === 0) {
        $question_id = str_replace('question_', '', $key);
       $score = intval($value);
        // Insert the response into the database
        mysqli_query($conn,"Insert into feedbackscore(question_id,score,student_id,subject_id, feedback_year )  
                     Values('$question_id','$score',$student_id,$subject_id, $fb_year)");
         
    }
}
header("location: dashboard_student.php");

?>