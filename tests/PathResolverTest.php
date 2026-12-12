<?php

namespace Test\Lucinda\Templating;

use Lucinda\Templating\PathResolver;
use Lucinda\Templating\Exceptions\ViewException;
use Lucinda\UnitTest\Result;

final class PathResolverTest
{
    public function resolveFile()
    {
        $path = (new PathResolver())->resolveFile(
            dirname(__DIR__) . '/tests_config/views',
            "test",
            "html",
            "import"
        );
        return new Result(
            str_ends_with($path, "/tests_config/views/test.html")
        );
    }

    public function rejectTraversal()
    {
        try {
            (new PathResolver())->resolveFile(
                dirname(__DIR__) . '/tests_config/views',
                "../test",
                "txt",
                "import"
            );
            return new Result(false);
        } catch (ViewException $e) {
            return new Result(
                str_contains($e->getMessage(), "Invalid relative path")
            );
        }
    }
    public function resolveFolder()
    {
        return new Result(
            (new PathResolver())->resolveFolder(
                dirname(__DIR__) . '/tests_config',
                "views",
                "namespace"
            ) == str_replace(
                "\\",
                "/",
                realpath(dirname(__DIR__) . '/tests_config/views')
            )
        );
    }


    public function resolveUserTag()
    {
        $path = (new PathResolver())->resolveUserTag(
            dirname(__DIR__) . '/tests_config/tags',
            "Greeting",
            "client",
            "html"
        );
        return new Result(
            str_ends_with($path, "/tests_config/tags/Greeting/client.html")
        );
    }


    public function normalize()
    {
        return new Result(
            (new PathResolver())->normalize("a\\b/c") === "a/b/c"
        );
    }
}
