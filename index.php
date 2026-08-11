<?php 
include_once "atas.php";

// Helper function untuk memotong teks (Mencegah duplicate error jika ada di file lain)
if(!function_exists('cutText2')){
    function cutText2($text, $length, $mode = 2) {
        if ($mode != 1) {
            $char = substr($text, $length - 1, 1);
            if ($mode == 2) {
                while($char != ' ' && $length > 0) {
                    $length--;
                    $char = substr($text, $length - 1, 1);
                }
            }
        }
        return substr($text, 0, $length);
    }
}
?>

<!-- Include Components -->
<?php 
include_once "components/hero.php";
include_once "components/shortcuts.php";
include_once "components/stats.php";
include_once "components/about.php";
include_once "components/vision.php";
include_once "components/services.php";
include_once "components/news.php";
include_once "components/gallery.php";
include_once "components/team.php";
include_once "components/map.php";
?>

<?php 
include_once "bawah.php";
?>
