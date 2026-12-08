<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Vanilla;

use Psr\Container\ContainerInterface;

/**
 * Adapts a PSR container to an interop container.
 */
class InteropContainer implements ContainerInterface
{
    /**
     * @var ContainerInterface
     */
    private $container;

    /**
     * InteropContainer constructor.
     *
     * @param ContainerInterface $container The container to adapt to.
     */
    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    /**
     * {@inheritdoc}
     */
    public function get($id)
    {
        return $this->container->get($id);
    }

    /**
     * {@inheritdoc}
     */
    public function has($id): bool
    {
        return $this->container->has($id);
    }
}
