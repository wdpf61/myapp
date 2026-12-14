<?php


function redirect($url = "")
{
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), "/");
    header("Location: " . $basePath . "/" . ltrim($url, "/"));
    exit;
}

function upload($file, $folder = "public/uploads", $name = null)
{
    if (!isset($_FILES[$file]) || $_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $tmp = $_FILES[$file]['tmp_name'];

    $extension = strtolower(pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION));


    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];

    if (!in_array($extension, $allowed)) {
        return false;
    }
    $path = __DIR__ . "/" . $folder;

    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
    if (is_null($name)) {
        $filename = uniqid() . "." . $extension;
    } else {
        $filename = $name . "." . $extension;
    }

    if (move_uploaded_file($tmp, $path . "/" . $filename)) {
        return $folder . "/" . $filename;
    }

    return false;
}

function response(array $data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

function url($path = "")
{
    return BASE_URL . ltrim($path, "/");
}

function e($value)
{
    echo htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function pageNumber($pagination)
{
    $current = (int) $pagination['current'];
    $pages = (int) $pagination['pages'];

    $start = max(1, $current - 2);
    $end = min($pages, $start + 4);

    $start = max(1, $end - 4);

    echo '<ul class="pagination">';

    // First
    echo "<li class='page-item'>
            <a class='page-link' href='?page=1'>First</a>
          </li>";

    // Previous
    if ($current > 1) {
        echo "<li class='page-item'>
                <a class='page-link' href='?page=" . ($current - 1) . "'>Previous</a>
              </li>";
    }

    // Page numbers
    for ($i = $start; $i <= $end; $i++) {

        $active = ($i == $current) ? 'active' : '';

        echo "<li class='page-item $active'>
                <a class='page-link' href='?page=$i'>$i</a>
              </li>";
    }

    // Next
    if ($current < $pages) {
        echo "<li class='page-item'>
                <a class='page-link' href='?page=" . ($current + 1) . "'>Next</a>
              </li>";
    }

    // Last
    echo "<li class='page-item'>
            <a class='page-link' href='?page=$pages'>Last</a>
          </li>";

    echo '</ul>';
}
