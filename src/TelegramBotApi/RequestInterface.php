<?php
namespace AppZz\Http\TelegramBotApi;

/**
 * Request Interface
 */
interface RequestInterface {

    public static function factory (array $input = []);

    public function __call ($method, $params);

    public function send ();

}
