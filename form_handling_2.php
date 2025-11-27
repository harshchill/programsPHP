<?php
if(isset($_POST['n'])){
    echo "Hi ".htmlspecialchars($_POST['n']);
}else{
    echo '<form method="post"><input name="n"><input type="submit"></form>';
}
?>