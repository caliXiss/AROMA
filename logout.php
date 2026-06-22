<?php
session_start();
session_destroy();
header('Location: /AROMA_Coffe-masterthree/index.php');
exit;