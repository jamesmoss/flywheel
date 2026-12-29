<?php

namespace JamesMoss\Flywheel;

use \JamesMoss\Flywheel\TestBase;

class CachedQueryTest extends TestBase
{
    public function testChangingDocumentClassDoesNotReuseCachedDocuments()
    {
        if (!ini_get('apc.enable_cli')) {
            $this->markTestSkipped('Enable APC on the command line with apc.enable_cli=1.');
        }

        $path = __DIR__ . '/fixtures/datastore/querytest';
        $default = new Repository('countries', new Config($path));
        $custom = new Repository('countries', new Config($path, array(
            'document_class' => __NAMESPACE__ . '\CountryDocument',
        )));

        foreach (array($default, $custom, $default) as $repo) {
            $query = new CachedQuery($repo);
            $result = $query->where('cca2', '==', 'GB')->execute();
            $expected = $repo === $custom ? 'CountryDocument' : 'Document';
            $this->assertSame(__NAMESPACE__ . '\\' . $expected, get_class($result[0]));
        }
    }

    public function testCache()
    {
        if (!ini_get('apc.enable_cli')) {
            $this->markTestSkipped(
              'The APC extension is not enabled on the command line. Set apc.enable_cli=1.'
            );
        }

        $path   = __DIR__ . '/fixtures/datastore/querytest';
        $config = new Config($path . '/');
        $repo   = new Repository('countries', $config);
        $query  = new CachedQuery($repo);

        $total = 0;

        for ($i = 0; $i < 100; $i++) {
            $start = microtime(true);
            $query->where('cca2', '==', 'GB');
            $query->execute();
            $total += microtime(true) - $start;
        }

    }
}

class CountryDocument extends Document
{
}
