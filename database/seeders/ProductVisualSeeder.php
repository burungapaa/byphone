<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

class ProductVisualSeeder
{
    public static function generate(string $slug, string $categorySlug, string $bodyColor, string $screenAccent): string
    {
        $svg = match ($categorySlug) {
            'iphone' => self::phoneSvg($bodyColor, $screenAccent),
            'ipad' => self::tabletSvg($bodyColor, $screenAccent),
            'mac' => self::laptopSvg($bodyColor, $screenAccent),
            'watch' => self::watchSvg($bodyColor, $screenAccent),
            'airpods' => self::audioSvg($bodyColor, $screenAccent),
            default => self::accessorySvg($bodyColor, $screenAccent),
        };

        $relativePath = "products/{$slug}.svg";
        Storage::disk('public')->put($relativePath, $svg);

        return $relativePath;
    }

    private static function phoneSvg(string $body, string $accent): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" fill="none">
  <rect width="640" height="480" fill="#F4F4F5"/>
  <ellipse cx="320" cy="426" rx="110" ry="12" fill="#E4E4E7"/>
  <rect x="232" y="64" width="176" height="352" rx="34" fill="{$body}" stroke="#D4D4D8" stroke-width="2"/>
  <rect x="242" y="74" width="156" height="332" rx="26" fill="#111215"/>
  <rect x="246" y="78" width="148" height="324" rx="22" fill="{$accent}"/>
  <rect x="292" y="88" width="56" height="14" rx="7" fill="#09090B"/>
  <circle cx="334" cy="95" r="3" fill="#27272A"/>
  <rect x="266" y="138" width="108" height="10" rx="5" fill="#FFFFFF" fill-opacity="0.22"/>
  <rect x="266" y="156" width="68" height="8" rx="4" fill="#FFFFFF" fill-opacity="0.14"/>
  <rect x="290" y="388" width="60" height="4" rx="2" fill="#FFFFFF" fill-opacity="0.45"/>
</svg>
SVG;
    }

    private static function tabletSvg(string $body, string $accent): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" fill="none">
  <rect width="640" height="480" fill="#F4F4F5"/>
  <ellipse cx="320" cy="420" rx="176" ry="12" fill="#E4E4E7"/>
  <rect x="136" y="78" width="368" height="328" rx="24" fill="{$body}" stroke="#D4D4D8" stroke-width="2"/>
  <rect x="148" y="90" width="344" height="304" rx="16" fill="#111215"/>
  <rect x="154" y="96" width="332" height="292" rx="12" fill="{$accent}"/>
  <rect x="178" y="124" width="140" height="12" rx="6" fill="#FFFFFF" fill-opacity="0.22"/>
  <rect x="178" y="144" width="96" height="8" rx="4" fill="#FFFFFF" fill-opacity="0.14"/>
  <rect x="280" y="374" width="80" height="4" rx="2" fill="#FFFFFF" fill-opacity="0.4"/>
</svg>
SVG;
    }

    private static function laptopSvg(string $body, string $accent): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" fill="none">
  <rect width="640" height="480" fill="#F4F4F5"/>
  <ellipse cx="320" cy="396" rx="228" ry="12" fill="#E4E4E7"/>
  <rect x="132" y="92" width="376" height="252" rx="16" fill="{$body}" stroke="#D4D4D8" stroke-width="2"/>
  <rect x="142" y="102" width="356" height="232" rx="10" fill="#111215"/>
  <rect x="148" y="108" width="344" height="220" rx="6" fill="{$accent}"/>
  <rect x="300" y="108" width="40" height="9" rx="3" fill="#111215"/>
  <path d="M96 348H544L526 376C522 382 515 386 507 386H133C125 386 118 382 114 376L96 348Z" fill="{$body}" stroke="#D4D4D8" stroke-width="2"/>
  <rect x="276" y="352" width="88" height="6" rx="3" fill="#A1A1AA" fill-opacity="0.5"/>
</svg>
SVG;
    }

    private static function watchSvg(string $body, string $accent): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" fill="none">
  <rect width="640" height="480" fill="#F4F4F5"/>
  <ellipse cx="320" cy="422" rx="88" ry="10" fill="#E4E4E7"/>
  <rect x="272" y="64" width="96" height="84" rx="16" fill="#27272A"/>
  <rect x="272" y="332" width="96" height="84" rx="16" fill="#27272A"/>
  <rect x="234" y="128" width="172" height="224" rx="44" fill="{$body}" stroke="#D4D4D8" stroke-width="2"/>
  <rect x="406" y="190" width="12" height="34" rx="6" fill="{$body}" stroke="#D4D4D8" stroke-width="1.5"/>
  <rect x="248" y="142" width="144" height="196" rx="34" fill="#09090B"/>
  <rect x="256" y="150" width="128" height="180" rx="28" fill="{$accent}"/>
  <circle cx="320" cy="240" r="42" stroke="#FFFFFF" stroke-opacity="0.3" stroke-width="6"/>
  <path d="M320 208V240L342 252" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
</svg>
SVG;
    }

    private static function audioSvg(string $body, string $accent): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" fill="none">
  <rect width="640" height="480" fill="#F4F4F5"/>
  <ellipse cx="320" cy="396" rx="126" ry="12" fill="#E4E4E7"/>
  <rect x="210" y="126" width="220" height="248" rx="56" fill="{$body}" stroke="#D4D4D8" stroke-width="2"/>
  <path d="M210 214H430" stroke="#D4D4D8" stroke-width="2"/>
  <rect x="294" y="206" width="52" height="16" rx="8" fill="#E4E4E7"/>
  <circle cx="320" cy="262" r="5" fill="{$accent}"/>
</svg>
SVG;
    }

    private static function accessorySvg(string $body, string $accent): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" fill="none">
  <rect width="640" height="480" fill="#F4F4F5"/>
  <ellipse cx="320" cy="400" rx="132" ry="12" fill="#E4E4E7"/>
  <circle cx="320" cy="236" r="118" fill="{$body}" stroke="#D4D4D8" stroke-width="2"/>
  <circle cx="320" cy="236" r="72" fill="#FFFFFF" stroke="#E4E4E7" stroke-width="2"/>
  <circle cx="320" cy="236" r="32" fill="{$accent}"/>
  <rect x="314" y="354" width="12" height="36" rx="4" fill="#A1A1AA"/>
</svg>
SVG;
    }
}
