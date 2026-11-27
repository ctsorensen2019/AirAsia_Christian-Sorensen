<?php
// Entry point: send everyone to the gift card list.
// card-list.php calls requireLogin(), which redirects anonymous visitors to login.php.
header('Location: card-list.php');
exit;