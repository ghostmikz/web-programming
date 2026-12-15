<?php
class Cover
{
    private const DIR = __DIR__ . '/../Client/wwwroot/covers/';
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const MAX_WIDTH = 600;

    public static function store(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return [false, 'Зураг хуулахад алдаа гарлаа.'];
        }
        if ($file['size'] > self::MAX_BYTES) {
            return [false, 'Зургийн хэмжээ 2MB-аас ихгүй байна.'];
        }
        $info = @getimagesize($file['tmp_name']);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
            return [false, 'Зөвхөн JPG эсвэл PNG зураг оруулна.'];
        }
        if ($info[0] < 100 || $info[1] < 150) {
            return [false, 'Зураг хэт жижиг байна (дор хаяж 100x150).'];
        }

        $src = $info[2] === IMAGETYPE_JPEG ? @imagecreatefromjpeg($file['tmp_name']) : @imagecreatefrompng($file['tmp_name']);
        if (!$src) {
            return [false, 'Зургийг уншиж чадсангүй.'];
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $tw = min($w, self::MAX_WIDTH);
        $th = (int)round($h * $tw / $w);
        $out = imagecreatetruecolor($tw, $th);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $src, 0, 0, 0, 0, $tw, $th, $w, $h);

        $name = bin2hex(random_bytes(12)) . '.jpg';
        imageinterlace($out, true);
        $ok = imagejpeg($out, self::DIR . $name, 82);
        return $ok ? [true, $name] : [false, 'Зургийг хадгалж чадсангүй.'];
    }

    public static function remove(?string $name): void
    {
        if ($name && preg_match('/^[a-f0-9]{24}\.jpg$/', $name) && is_file(self::DIR . $name)) {
            unlink(self::DIR . $name);
        }
    }

    public static function url(?string $name): ?string
    {
        return $name && preg_match('/^[a-f0-9]{24}\.jpg$/', $name) ? 'Client/wwwroot/covers/' . $name : null;
    }
}
