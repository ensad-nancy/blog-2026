<?php
$base = "articles";

$renameContent = file_get_contents(__DIR__ . "/rename.json");
$renames = json_decode($renameContent, true, 512, JSON_THROW_ON_ERROR);

function getPseudoAndThemeName(array $renames, string $student, string $field): string{
    $studentNames = $renames[$student];

    $newName = $studentNames[$field] ?? null;
    return is_string($newName) && $newName !== "" ? $newName : $student;
}

// Ne garder que les dossiers dans "articles"
$students = array_filter(array_diff(scandir($base), [".", ".."]), function ($item) use ($base) {
    return is_dir("$base/$item");
});

require_once "assets/Parsedown.php";

$student = $_GET['student'];
$file = $_GET['file'];
$authorName = getPseudoAndThemeName($renames, $student, 'pseudo');

$path = "articles/$student/$file";

if (!file_exists($path)) {
    die("Article introuvable.");
}

// Parse front matter
function parseFrontMatter($path)
{
    $content = file_get_contents($path);
    $meta = [];
    if (preg_match('/^---\s*(.*?)\s*---/s', $content, $matches)) {
        $lines = explode("\n", $matches[1]);
        foreach ($lines as $line) {
            if (strpos($line, ":") !== false) {
                list($key, $value) = explode(":", $line, 2);
                $meta[trim($key)] = trim($value);
            }
        }
        $content = trim(substr($content, strlen($matches[0])));
    }
    return [$meta, $content];
}

list($meta, $mdContent) = parseFrontMatter($path);

$title = $meta['title'] ?? pathinfo($file, PATHINFO_FILENAME);
$date = $meta['date'] ?? '';
$tags = $meta['tags'] ?? '';

$Parsedown = new Parsedown();
$htmlContent = $Parsedown->text($mdContent);

$mdContent = preg_replace(
    '/\!\[(.*?)\]\((images\/.*?)\)/i',
    '![$1](articles/' . $student . '/$2)',
    $mdContent
);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($title) ?>
    </title>
    <script src="assets/script-article.js" defer></script>
</head>

<body>

    <a href="index.php">← Retour</a>

    <div id="themes">
        <legend>Changer le thème :</legend>
        <?php foreach ($students as $themeStudent): $studentSlug = htmlspecialchars($themeStudent); ?>
        <?php $themeName = getPseudoAndThemeName($renames, $themeStudent, 'theme-name'); ?>
        <div>
            <input id="theme-<?= $studentSlug ?>" type="radio" name="theme" value="<?= $studentSlug ?>"
                onChange="changeTheme()" checked />
            <label for="theme-<?= $studentSlug ?>">
                <?= htmlspecialchars($themeName) ?>
            </label>
        </div>
        <?php endforeach; ?>
    </div>

    <header>
        <p class="title"><?= htmlspecialchars($title) ?></p>
        <p class="author"><?= htmlspecialchars($authorName) ?></p>
        <?php if ($date): ?>
            <p class="date"><?= htmlspecialchars($date) ?></p>
        <?php endif; ?>
        <?php if ($tags): ?>
            <p class="tags">
                <?php foreach (explode(',', $tags) as $tag): ?>
                    <?php if (isset($tag) && $tag !== ''): ?>
                        <span class="tag">
                            <?= htmlspecialchars(trim($tag)) ?>
                        </span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
    </header>

    <article>
        <?php echo $Parsedown->text($mdContent); ?>
    </article>

</body>

</html>