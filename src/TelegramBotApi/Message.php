<?php
namespace AppZz\Http\TelegramBotApi;
use AppZz\Http\CurlClient;
use AppZz\Helpers\Arr;

/**
 * Telegram message library
 */
class Message extends Request implements RequestInterface {

    private $_title;
    private $_text;

    /**
     * Allowed methods
     * @var array
     */
    private $_methods = [
        'text',
        'markdown', //depracated, always on
        'silent',
        'title',
        'raw_text',
        'url',
        'protect'
    ];

	public function __construct (array $input = [])
    {
        parent::__construct($input);
        $this->_text = [];
        $this->_title = '';
        $this->_payload['parse_mode'] = 'MarkdownV2';
        $this->_method = 'sendMessage';
	}

    public static function factory (array $input = [])
    {
        return new Message ($input);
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

            case 'markdown':
                $method = null;
            break;

            case 'title':
                $method = null;
                $this->_title = '*' . Request::escape_text ($value) . "*" . Request::escape_text ("\n");
            break;

            case 'text':
                $method = null;
                $this->_text[] = Request::escape_text ($value);
            break;

            case 'url':
                $method = null;
                $value2 = Arr::get($params, 1);
                $this->_text[] = sprintf ('[%s](%s)', Request::escape_text ($value2), Request::escape_text ($value));
            break;

            case 'raw_text' :
                $method = 'text';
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
        if (empty ($this->_payload['text']) and ! empty ($this->_text)) {
            $message = '';

            if ( ! empty ($this->_title)) {
                $message .= $this->_title;
            }

            foreach ($this->_text as $num=>$txt) {
                $message .= $txt;

                if ($num !== (count($this->_text)-1)) {
                    $message .= Request::escape_text ("\n");
                }
            }

            $this->_payload['text'] = $message;
        }

        if (empty ($this->_payload['text'])) {
            throw new \InvalidArgumentException ('Excepted message text');
        }

        return $this->_send ();
    }
}
