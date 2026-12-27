--TEST--
Files::base64ToImage distinguishes invalid image types from Base64 decoding failures
--FILE--
<?php
namespace Contao\CoreBundle;

class ContaoCoreBundle
{
    public static function getVersion(): string
    {
        return '4.13.0';
    }
}

namespace Contao;

use WEM\UtilsBundle\Classes\Files;

class Config
{
    public static function get(string $key): string
    {
        return 'png';
    }
}

require __DIR__.'/../src/Classes/Files.php';

foreach (['data:image/gif;base64,YQ==', 'data:image/png;base64,'] as $input) {
    try {
        Files::base64ToImage($input, 'files', 'test');
    } catch (\Exception $e) {
        echo get_class($e), ': ', $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
InvalidArgumentException: No valid type found
UnexpectedValueException: base64_decode failed
