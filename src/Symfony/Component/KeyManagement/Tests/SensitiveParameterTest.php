<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\KeyManagement\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\Component\KeyManagement\Bridge\AwsKms\AwsKmsFactory;
use Symfony\Component\KeyManagement\Bridge\AzureKeyVault\AzureKeyVaultFactory;
use Symfony\Component\KeyManagement\Bridge\Flysystem\FlysystemKmsFactory;
use Symfony\Component\KeyManagement\Bridge\GoogleCloudKms\GoogleCloudKmsFactory;
use Symfony\Component\KeyManagement\Bridge\HashiCorpVault\TransitKmsFactory;
use Symfony\Component\KeyManagement\Bridge\Scaleway\ScalewayKmsFactory;
use Symfony\Component\KeyManagement\Exception\UnsupportedSchemeException;

class SensitiveParameterTest extends TestCase
{
    public function testDsnIsMarkedAsSensitive()
    {
        $methodsByClass = [
            AwsKmsFactory::class => ['supports', 'create', 'validateOptions', 'timeoutOptions'],
            AzureKeyVaultFactory::class => ['supports', 'create', 'algorithmOption', 'validateOptions', 'timeoutOptions'],
            FlysystemKmsFactory::class => ['supports', 'create', 'buildKeyLoader', 'validateOptions'],
            GoogleCloudKmsFactory::class => ['supports', 'create', 'validateOptions', 'timeoutOptions'],
            TransitKmsFactory::class => ['supports', 'create', 'validateOptions', 'timeoutOptions'],
            ScalewayKmsFactory::class => ['supports', 'create', 'validateOptions', 'timeoutOptions'],
            UnsupportedSchemeException::class => ['__construct'],
        ];

        foreach ($methodsByClass as $class => $methods) {
            foreach ($methods as $method) {
                $parameter = new \ReflectionParameter([$class, $method], 'dsn');

                $this->assertNotEmpty($parameter->getAttributes(\SensitiveParameter::class), \sprintf('%s::%s() must redact its DSN.', $class, $method));
            }
        }
    }
}
