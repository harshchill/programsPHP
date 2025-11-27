<?php
if(isset($_POST['t'])){
    echo "Length: ".strlen($_POST['t']);
}else{
    echo '<form method="post"><input name="t"><input type="submit"></form>';
}
?>