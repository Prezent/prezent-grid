<?php

namespace Prezent\Grid\Twig\Node;

use Twig\Attribute\YieldReady;
use Twig\Compiler;
use Twig\Node\Node;

/**
 * The 'grid_theme' node.
 *
 * Heavily inspired by Symfony\Bridge\Twig\Node\FormThemeNode
 *
 * @author Fabien Potencier <fabien@symfony.com>
 * @author Sander Marechal
 */
#[YieldReady]
class GridThemeNode extends Node
{
    public function __construct(Node $grid, Node $resources, $lineno, $tag = null)
    {
        $nodes = ['grid' => $grid, 'resources' => $resources];

        // Since Twig 3.12 the parser sets the tag itself (through setNodeTag()) and passing it at all is deprecated
        if (method_exists(Node::class, 'setNodeTag')) {
            parent::__construct($nodes, [], $lineno);
        } else {
            parent::__construct($nodes, [], $lineno, $tag);
        }
    }

    /**
     * Compiles the node to PHP.
     *
     * @param Compiler $compiler A Compiler instance
     */
    public function compile(Compiler $compiler): void
    {
        $class = \Prezent\Grid\Twig\GridRenderer::class;

        $compiler
            ->addDebugInfo($this)
            ->write('$this->env->getRuntime(\''.$class.'\')->setTheme(')
            ->subcompile($this->getNode('grid'))
            ->raw(', ')
            ->subcompile($this->getNode('resources'))
            ->raw(");\n");
    }
}
