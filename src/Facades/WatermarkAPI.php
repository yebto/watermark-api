<?php

namespace Yebto\WatermarkAPI\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array addText(string $text, array $extra = [])
 * @method static array addImage(array $extra = [])
 * @method static array addPattern(array $extra = [])
 * @method static array addCode(array $extra = [])
 * @method static array addAudio(array $extra = [])
 * @method static array preview(array $extra = [])
 * @method static array batch(array $extra = [])
 * @method static array batchRemove(array $extra = [])
 * @method static array batchStatus(string $batch_id, array $extra = [])
 * @method static array templates(array $extra = [])
 * @method static array templateSave(array $extra = [])
 * @method static array templateDelete(string $template_id, array $extra = [])
 * @method static array detect(array $extra = [])
 * @method static array verify(array $extra = [])
 * @method static array remove(array $extra = [])
 * @method static array status(string $job_id, array $extra = [])
 * @method static array download(string $job_id, array $extra = [])
 * @method static array brandKitSave(array $extra = [])
 * @method static array brandKitList(array $extra = [])
 * @method static array brandKitDelete(string $brand_kit_id, array $extra = [])
 * @method static array decodeCode(array $extra = [])
 * @method static array readCode(array $extra = [])
 */
class WatermarkAPI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'yebto-watermark';
    }
}
