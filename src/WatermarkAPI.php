<?php

namespace Yebto\WatermarkAPI;

use Yebto\ApiClient\YebtoClient;

class WatermarkAPI extends YebtoClient
{
    protected function module(): string
    {
        return 'watermark';
    }

    protected function defaults(): array
    {
        return [
            'base_url' => 'https://api.yeb.to/v1',
            'key'      => null,
            'curl'     => [
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_USERAGENT      => 'yebto-watermark-api-php',
            ],
        ];
    }

    /**
     * Add a text watermark
     */
    public function addText(string $text, array $extra = []): array
    {
        return $this->post('add-text', array_merge(compact('text'), $extra));
    }

    /**
     * Add an image watermark
     */
    public function addImage(array $extra = []): array
    {
        return $this->post('add-image', $extra);
    }

    /**
     * Add a repeating pattern watermark
     */
    public function addPattern(array $extra = []): array
    {
        return $this->post('add-pattern', $extra);
    }

    /**
     * Add a barcode/QR code watermark
     */
    public function addCode(array $extra = []): array
    {
        return $this->post('add-code', $extra);
    }

    /**
     * Add an audio watermark
     */
    public function addAudio(array $extra = []): array
    {
        return $this->post('add-audio', $extra);
    }

    /**
     * Preview a watermark before applying
     */
    public function preview(array $extra = []): array
    {
        return $this->post('preview', $extra);
    }

    /**
     * Batch watermark multiple files
     */
    public function batch(array $extra = []): array
    {
        return $this->post('batch', $extra);
    }

    /**
     * Batch remove watermarks
     */
    public function batchRemove(array $extra = []): array
    {
        return $this->post('batch-remove', $extra);
    }

    /**
     * Check batch job status
     */
    public function batchStatus(string $batch_id, array $extra = []): array
    {
        return $this->post('batch-status', array_merge(compact('batch_id'), $extra));
    }

    /**
     * List watermark templates
     */
    public function templates(array $extra = []): array
    {
        return $this->post('templates', $extra);
    }

    /**
     * Save a watermark template
     */
    public function templateSave(array $extra = []): array
    {
        return $this->post('template-save', $extra);
    }

    /**
     * Delete a watermark template
     */
    public function templateDelete(string $template_id, array $extra = []): array
    {
        return $this->post('template-delete', array_merge(compact('template_id'), $extra));
    }

    /**
     * Detect watermarks in a file
     */
    public function detect(array $extra = []): array
    {
        return $this->post('detect', $extra);
    }

    /**
     * Verify a watermark
     */
    public function verify(array $extra = []): array
    {
        return $this->post('verify', $extra);
    }

    /**
     * Remove a watermark from a file
     */
    public function remove(array $extra = []): array
    {
        return $this->post('remove', $extra);
    }

    /**
     * Check watermark job status
     */
    public function status(string $job_id, array $extra = []): array
    {
        return $this->post('status', array_merge(compact('job_id'), $extra));
    }

    /**
     * Download a watermarked file
     */
    public function download(string $job_id, array $extra = []): array
    {
        return $this->post('download', array_merge(compact('job_id'), $extra));
    }

    /**
     * Save a brand kit
     */
    public function brandKitSave(array $extra = []): array
    {
        return $this->post('brand-kit-save', $extra);
    }

    /**
     * List brand kits
     */
    public function brandKitList(array $extra = []): array
    {
        return $this->post('brand-kit-list', $extra);
    }

    /**
     * Delete a brand kit
     */
    public function brandKitDelete(string $brand_kit_id, array $extra = []): array
    {
        return $this->post('brand-kit-delete', array_merge(compact('brand_kit_id'), $extra));
    }

    /**
     * Decode a barcode/QR watermark
     */
    public function decodeCode(array $extra = []): array
    {
        return $this->post('decode-code', $extra);
    }

    /**
     * Read a barcode/QR watermark from file
     */
    public function readCode(array $extra = []): array
    {
        return $this->post('read-code', $extra);
    }
}
