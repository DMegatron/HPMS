<?php

namespace App\Services;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCodeService
{
    /**
     * Generate QR code as SVG
     */
    public function generateSvg(string $data, int $size = 300): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size),
            new SvgImageBackEnd()
        );
        
        $writer = new Writer($renderer);
        return $writer->writeString($data);
    }

    /**
     * Generate QR code as base64 encoded SVG
     */
    public function generateBase64Svg(string $data, int $size = 300): string
    {
        $svg = $this->generateSvg($data, $size);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Generate gate pass QR data
     */
    public function generateGatePassData($gatePass): string
    {
        return json_encode([
            'type' => 'gate_pass',
            'id' => $gatePass->id,
            'user_id' => $gatePass->user_id,
            'user_name' => $gatePass->user->name,
            'student_id' => $gatePass->user->student_id,
            'from_datetime' => $gatePass->from_datetime->toIso8601String(),
            'to_datetime' => $gatePass->to_datetime->toIso8601String(),
            'pass_type' => $gatePass->pass_type,
            'qr_code' => $gatePass->qr_code,
            'generated_at' => now()->toIso8601String()
        ]);
    }

    /**
     * Generate leave pass QR data
     */
    public function generateLeavePassData($leavePass): string
    {
        return json_encode([
            'type' => 'leave_pass',
            'id' => $leavePass->id,
            'user_id' => $leavePass->user_id,
            'user_name' => $leavePass->user->name,
            'student_id' => $leavePass->user->student_id,
            'from_date' => $leavePass->from_date->toDateString(),
            'to_date' => $leavePass->to_date->toDateString(),
            'qr_code' => $leavePass->qr_code,
            'generated_at' => now()->toIso8601String()
        ]);
    }
}
