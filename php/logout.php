<?php
//resumes current session and destroys all saved session data
session_start();
session_destroy();
header('Location: login.php');