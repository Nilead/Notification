<?php
/**
 * Created by Rubikin Team.
 * ========================
 * Date: 2013-12-24
 * Time: 03:02:58 AM
 *
 * Question? Come to our website at http://rubikin.com
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Nilead\Notification\Consumer;

use Nilead\Notification\Message\MessageInterface;
use Nilead\NotificationComponent\Model\NotificationInterface;

/**
 * A consumer is a program that mostly waits to receive messages and send them
 *
 * Consumer does not know how to generate the message itself
 */
interface SendableConsumerInterface extends ConsumerInterface
{
    /**
     * @param array $data
     *
     * @return MessageInterface[]
     */
    public function parse(array $data);

    /**
     * Get unique name of the consumer
     * @param MessageInterface $message
     * @param array $configurations
     * @param bool $allowDuplicated
     *
     * @return boolean|NotificationInterface
     */
    public function send(MessageInterface $message, array $configurations = [], bool $allowDuplicated = true);
}
