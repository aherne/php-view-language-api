<?php

namespace Test\Lucinda\Templating;

use Lucinda\Templating\TagExpressionParser;
use Lucinda\UnitTest\Result;
use Lucinda\Templating\History\SourceDocument;
use Lucinda\Templating\TagExpressionParser as TemplatingTagExpressionParser;

final class TagExpressionParserTest
{
    public function parse()
    {
        $object = new TagExpressionParser();
        return new Result(
            $object->parse(
                'asd <:if test="${qwe.rty}"/>fgh</if> jkl'
            ) == 'asd <:if test="$qwe["rty"]"/>fgh</if> jkl'
        );
    }
    public function parseDocument()
    {
        $doc = new SourceDocument('${data.name}', 'attribute.tpl', 3);
        $compiled = (new TemplatingTagExpressionParser())->parseDocument(
            $doc
        );
        return new \Lucinda\UnitTest\Result($compiled->getText()
            === '$data["name"]'
            && $compiled->getSourceLocation()['line'] === 3);
    }
}
