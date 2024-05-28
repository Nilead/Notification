<?php
/**
 * Created by Rubikin Team.
 * ========================
 * Date: 2/13/2015
 * Time: 10:08 AM
 * Author: vu
 * Question? Come to our website at http://rubikin.com
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Nilead\Notification\Message;

use Nilead\Utility\StringUtility;
use Nilead\Exception\Runtime\Common\UnsupportedOperationException;

/**
 * Class Message
 * @package Nilead\Notification\Message
 */
class Message implements MessageInterface
{
    /**
     * @var int|null
     */
    protected ?int $id = null;

    /**
     * @var array
     */
    protected $data = [];

    /**
     * @var array
     */
    protected $metadata = [];

    /**
     * @var string
     */
    protected $current = '';

    /**
     * @var bool
     */
    protected $propagate = true;

    /**
     * @var bool
     */
    protected $queue = true;

    /**
     * {@inheritdoc}
     */
    public function setId(?int $id): MessageInterface
    {
        $this->id = $id;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function setData(array $data)
    {
        $this->data = $data;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * {@inheritdoc}
     */
    public function getMetadata()
    {
        return $this->metadata;
    }

    /**
     * {@inheritdoc}
     */
    public function setMetadata(array $metadata)
    {
        $this->metadata = $metadata;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getMetadatum(string $key, $default = null)
    {
        return $this->metadata[$key] ?? null;
    }

    /**
     * {@inheritdoc}
     */
    public function setMetadatum(string $key, $value)
    {
        $this->metadata[$key] = $value;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getCurrent()
    {
        return $this->current;
    }

    /**
     * {@inheritdoc}
     */
    public function setCurrent($current)
    {
        $this->current = $current;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function has($key)
    {
        return \array_key_exists($key, $this->data);
    }

    /**
     * {@inheritdoc}
     */
    public function get($key, $default = null)
    {
        return \array_key_exists($key, $this->data) ? $this->data[$key] : $default;
    }

    /**
     * {@inheritdoc}
     */
    public function set($key, $value)
    {
        $this->data[$key] = $value;

        $this->setCurrent($key);

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function stopPropagate()
    {
        $this->propagate = false;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getPropagate()
    {
        return $this->propagate;
    }

    /**
     * @return self
     */
    public function skipQueue()
    {
        $this->queue = false;

        return $this;
    }

    /**
     * @return bool
     */
    public function canQueue()
    {
        return $this->queue;
    }

    /**
     * @param string $method
     * @param array  $arguments
     *
     * @return mixed|null
     * @throws UnsupportedOperationException
     */
    public function __call($method, $arguments)
    {
        $name = StringUtility::tableize($method);

        if (0 === strpos($name, 'get_')) {
            $key = substr($method, 3);

            if ($this->has($realKey = StringUtility::toCamelCase($key))) {
                return $this->get($realKey);
            }

            if ($this->has($realKey = StringUtility::tableize($key))) {
                return $this->get($realKey);
            }

            return null;
        }

        if (0 === strpos($name, 'set_')) {
            $key = substr($method, 3);

            if ($this->has($realKey = StringUtility::tableize($key))) {
                return $this->set($realKey, $arguments[0]);
            }

            $realKey = StringUtility::toCamelCase($key);
            return $this->set($realKey, $arguments[0]);
        }

        throw new UnsupportedOperationException('Bad method call', 1);
    }
}
