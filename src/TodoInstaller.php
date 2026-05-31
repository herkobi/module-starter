<?php

declare(strict_types=1);

namespace Herkobi\Todo;

/**
 * Opsiyonel kurulum kancası. module.json'ın ifade edemediği mantık için
 * (veri taşıma, dış servis temizliği). herkobi:install / herkobi:uninstall
 * komutları, sınıf {ProviderNamespace}\{Studly(key)}Installer adıyla varsa
 * ilgili metodu otomatik çağırır.
 *
 * İhtiyaç yoksa bu dosyayı tamamen silebilirsin.
 */
final class TodoInstaller
{
    public function installed(): void
    {
        // Kurulumdan hemen sonra çalışır (publish + migrate + yetki seed'inden sonra).
    }

    public function uninstalling(): void
    {
        // Kaldırma başlamadan önce çalışır (dosya/yetki temizliğinden önce).
    }
}
