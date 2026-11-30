<?php

namespace Prezent\Grid\Twig\Tests\TokenParser;

use Prezent\Grid\Twig\TokenParser\GridThemeTokenParser;
use Prezent\Grid\Twig\Node\GridThemeNode;
use Twig\Environment;
use Twig\Loader\LoaderInterface;
use Twig\Node\Expression\ArrayExpression;
use Twig\Node\Expression\ConstantExpression;
use Twig\Node\Expression\NameExpression;
use Twig\Node\Expression\Variable\ContextVariable;
use Twig\Node\Node;
use Twig\Parser;
use Twig\Source;

class GridThemeTokenParserTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @dataProvider getTestsForGridTheme
     */
    public function testCompile($source, $expected)
    {
        $env = new Environment($this->createMock(LoaderInterface::class), array('cache' => false, 'autoescape' => false, 'optimizations' => 0));
        $env->addTokenParser(new GridThemeTokenParser());
        $source = new Source($source, 'template.html.twig');
        $stream = $env->tokenize($source);
        $parser = new Parser($env);

        $expected->setSourceContext($source);

        $this->assertEquals($expected, $parser->parse($stream)->getNode('body')->getNode(0));
    }

    public function getTestsForGridTheme()
    {
        return array(
            array(
                '{% grid_theme grid "tpl1" %}',
                $this->gridThemeNode(
                    new ArrayExpression(array(
                        new ConstantExpression(0, 1),
                        new ConstantExpression('tpl1', 1),
                    ), 1)
                ),
            ),
            array(
                '{% grid_theme grid "tpl1" "tpl2" %}',
                $this->gridThemeNode(
                    new ArrayExpression(array(
                        new ConstantExpression(0, 1),
                        new ConstantExpression('tpl1', 1),
                        new ConstantExpression(1, 1),
                        new ConstantExpression('tpl2', 1),
                    ), 1)
                ),
            ),
            array(
                '{% grid_theme grid with "tpl1" %}',
                $this->gridThemeNode(
                    new ConstantExpression('tpl1', 1)
                ),
            ),
            array(
                '{% grid_theme grid with ["tpl1"] %}',
                $this->gridThemeNode(
                    new ArrayExpression(array(
                        new ConstantExpression(0, 1),
                        new ConstantExpression('tpl1', 1),
                    ), 1)
                ),
            ),
            array(
                '{% grid_theme grid with ["tpl1", "tpl2"] %}',
                $this->gridThemeNode(
                    new ArrayExpression(array(
                        new ConstantExpression(0, 1),
                        new ConstantExpression('tpl1', 1),
                        new ConstantExpression(1, 1),
                        new ConstantExpression('tpl2', 1),
                    ), 1)
                ),
            ),
        );
    }

    /**
     * The node the parser produces for `grid_theme grid ...` on the installed Twig version
     */
    private function gridThemeNode(Node $resources): GridThemeNode
    {
        // Twig 3.15 parses a variable into a ContextVariable instead of a NameExpression
        $grid = class_exists(ContextVariable::class) ? new ContextVariable('grid', 1) : new NameExpression('grid', 1);

        $node = new GridThemeNode($grid, $resources, 1, 'grid_theme');

        // Since Twig 3.12 the parser sets the tag instead of the node's constructor
        if (method_exists($node, 'setNodeTag')) {
            $node->setNodeTag('grid_theme');
        }

        return $node;
    }
}
