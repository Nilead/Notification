<?php
/**
 * Created by Rubikin Team.
 * ========================
 * Date: 2013-12-24
 * Time: 02:38:13 AM
 *
 * Question? Come to our website at http://rubikin.com
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Nilead\Notification\Message;

/**
 * Message interface
 *
 * A sample message interface for email notification
 */
interface EmailMessageInterface extends MessageInterface
{
    /**
     * Gets the message identifier.
     *
     * @return integer
     */
    public function getId(): int;

    /**
     * Sets the message identifier.
     *
     * @param integer $id Message identifier
     *
     * @return self
     */
    public function setId($id);

    /**
     * Set sendFrom addresses.
     *
     * $from can be either a string or an array
     * It is up to the consumer to decide how to parse this array
     * @link http://swiftmailer.org/docs/messages.html
     *
     * ['receiver@domain.org', 'other@domain.org' => 'A name']
     *
     * @param $from
     *
     * @return mixed
     */
    public function setFrom($from);

    /**
     * Get the sendFrom addresses
     *
     * @return array
     */
    public function getFrom();

    /**
     * Set sendTo addresses.
     *
     * $to can be either a string or an array
     * It is up to the consumer to decide how to parse this array
     * @link http://swiftmailer.org/docs/messages.html
     *
     * @param $to
     *
     * @return mixed
     */
    public function setTo($to);

    /**
     * Get the sendTo addresses
     *
     * @return mixed
     */
    public function getTo();

    /**
     * @param array|string $replyTo
     *
     * @return self
     */
    public function setReplyTo($replyTo);

    /**
     * Gets the replyTo address(es)
     *
     * @return array|string
     */
    public function getReplyTo();

    /**
     * @param string $returnPath
     *
     * @return self
     */
    public function setReturnPath($returnPath);

    /**
     * Gets the returnPath address
     *
     * @return string
     */
    public function getReturnPath();

    /**
     * @param string $subject
     *
     * @return self
     */
    public function setSubject($subject);

    /**
     * Gets the message body
     *
     * @return string
     */
    public function getSubject();

    /**
     * @param string|null $body
     *
     * @return self
     */
    public function setBody(?string $body);

    /**
     * Gets the message body
     *
     * @return string|null
     */
    public function getBody(): ?string;

    /**
     * @return mixed
     */
    public function getBodyFile();

    /**
     * @param array $bodyFile
     * @return mixed
     */
    public function setBodyFile(array $bodyFile);

    /**
     * @param string|null $bodyHtml
     *
     * @return self
     */
    public function setBodyHtml(?string $bodyHtml);

    /**
     * Gets the message body (html)
     *
     * @return string|null
     */
    public function getBodyHtml(): ?string;

    /**
     * @return array
     */
    public function getBodyHtmlFile();

    /**
     * @param array $bodyHtmlFile
     * @return mixed
     */
    public function setBodyHtmlFile(array $bodyHtmlFile);

    /**
     * @param array $data
     */
    public function setData(array $data);

    /**
     * @return array
     */
    public function getData();
}
