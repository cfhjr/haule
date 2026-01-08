<?php
$video = "../uploads/videos/6956ceeb4f751.mp4";

if (file_exists($video)) {
    echo "Video exists! ✅<br>";
    echo '<video width="480" controls>
            <source src="' . $video . '" type="video/mp4">
          </video>';
} else {
    echo "Video does not exist ❌";
}
?>
