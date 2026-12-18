<?php
namespace AppZz\Http\TelegramBotApi;
use AppZz\Http\CurlClient;
use AppZz\Helpers\Arr;

/**
 * Telegram photo library
 */
class Photo extends Request implements RequestInterface {

    /**
     * Allowed methods
     * @var array
     */
    private $_methods = [
        'caption',
        'spoiler',
        'silent',
        'url',
        'protect'
    ];

    public function __construct (array $input = [])
    {
        parent::__construct($input);
        $this->_method = 'sendPhoto';
        $this->_payload['parse_mode'] = 'MarkdownV2';
    }

    public static function factory (array $input = [])
    {
        return new Photo ($input);
    }

    public function __call ($method, $params)
    {
        if ( ! in_array ($method, $this->_methods)) {
            throw new \BadMethodCallException ('Wrong method: ' . $method);
        }

        $value = Arr::get($params, 0);

        switch ($method) {
            case 'silent':
                $method = 'disable_notification';
                $value = (bool)$value;
            break;

            case 'caption':
                $method = 'caption';
                $value = Request::escape_text ($value);
            break;

            case 'url':
                $method = 'photo';
            break;

            case 'spoiler':
                $method = 'has_spoiler';
                $value = (bool)$value;
            break;

            case 'protect':
                $method = 'protect_content';
            break;
        }

        if ( ! empty ($method)) {
            $this->_payload[$method] = $value;
        }

        return $this;
    }

    public function send ()
    {
        return $this->_send ();
    }
}
