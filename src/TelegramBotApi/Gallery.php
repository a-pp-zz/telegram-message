<?php
namespace AppZz\Http\TelegramBotApi;
use AppZz\Http\CurlClient;
use AppZz\Helpers\Arr;

/**
 * Telegram media group library
 */
class Gallery extends Request implements RequestInterface {

    /**
     * Allowed methods
     * @var array
     */
    private $_methods = [
        'silent',
        'url',
        'urls',
        'protect',
        'caption',
        'spoiler',
    ];

    private $_default_caption;
    private $_default_spoiler;

    public function __construct (array $input = [])
    {
        parent::__construct($input);
        $this->_method = 'sendMediaGroup';
    }

    public static function factory ($input = [])
    {
        return new Gallery ($input);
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
                $method = NULL;
                $this->_default_caption = Request::escape_text ($value);
            break;

            case 'spoiler':
                $method = NULL;
                $this->_default_spoiler = (bool)$value;
            break;

            case 'url':
                $method = NULL;
                $obj = [
                    'type'        => 'photo',
                    'media'       => $value,
                    'caption'     => Arr::path ($params, '1.caption', '.', $this->_default_caption),
                    'has_spoiler' => Arr::path ($params, '1.spoiler', '.', $this->_default_spoiler),
                    'parse_mode'  => 'MarkdownV2'
                ];
                $this->_payload['media'][] = $obj;
            break;

            case 'urls':
                $method = NULL;
                if ( ! empty ($value)) {
                    foreach ($value as $url):
                        $this->url ($url, []);
                    endforeach;
                }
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
        if (empty($this->_payload['media'])) {
            throw new \InvalidArgumentException ('Media not specified');
        }

        if (count($this->_payload['media']) < 2) {
            throw new \InvalidArgumentException ('Needed minimum 2 photo');
        }

        return $this->_send ();
    }
}
