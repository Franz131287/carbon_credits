 <?php 
opcache_invalidate(__FILE__, true); 
$imagine = $_GET['imagine'];
$image = "libs/ajax/uploads/$imagine";//your image source
$rand = rand(1, 9999999);
if(isset($_POST["degree"])){
    // Rotation Degree
    $degree = $_POST["degree"];

    // new image
        $source = imagecreatefromjpeg($image);
        $rotate = imagerotate($source, $degree, 0);
        $image = imagejpeg($rotate, realpath($image), 100);
        imagedestroy($source);
        imagedestroy($rotate);
        echo "Rotation Committed ";
        exit();
  }
?>
<html>
  <head>
    <title>Rotire imagini</title>
<script type="text/javascript">
function _(x){
    //function to avoid repetition of: document.getElementById(x)
    return document.getElementById(x);
}
function ajaxObj( meth, url ) {
    //function to enable ajax
    var x = new XMLHttpRequest();
    x.open( meth, url, true );
    x.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    return x;
    }
    function ajaxReturn(x){
    if(x.readyState == 4 && x.status == 200){
       return true; 
    }
}
var deg = 0;
function left(){
    var d = deg - 90;
    _("image").style = "-webkit-transform: rotate("+d+"deg); -moz-transform: rotate("+d+"deg); filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);";
    window.deg = d;
}
function right(){
    var d = deg + 90;
    _("image").style = "-webkit-transform: rotate("+d+"deg); -moz-transform: rotate("+d+"deg); filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=1);";
    window.deg = d;
}
function commit(){
    if(deg != ""){
        alert(deg);
_("commit").innerHTML = '<span style="color:#999;  font-weight:bold;">Committing Rotation...</span>';
var ajax = ajaxObj("GET", "img-rotate.php?imagine=<?= $imagine ?>&test=<?= $rand ?>&rotate="+deg);
        ajax.onreadystatechange = function() {
       if(ajaxReturn(ajax) == true) {
           _("commit").innerHTML = ajax.responseText;
       } 
        }
        ajax.send("rotation="+deg + "&imagine=leroy.png");
}
}
</script>
  </head>
  <body>
    <div id="container" style="margin:0pt auto; width:600px;">
      <h2>Pagina rotire imagini</h2>
      <div>
        <img alt="Image Rotation Using AJAX & PHP" src="<?php echo $image; ?>" width="300" height="auto" ondragstart="return false;" id="image"></img>
      </div>
      <div style="float:right;margin-top:10px;">
        <a id="left" href="#" onClick="return false" onMouseDown="left()">
          Rotire la stanga
        </a>&nbsp;&middot;&nbsp;
        <a id="right" href="#" onClick="return false" onMouseDown="right()">
          Rotire la dreapta
        </a>&nbsp;&middot;&nbsp;
        <a id="commit" href="#" onClick="return false" onMouseDown="commit()">
          Comite rotirea
        </a>
      </div>
      </div>
  </body>
</html>