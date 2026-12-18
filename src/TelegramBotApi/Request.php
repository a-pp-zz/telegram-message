<?php
namespace AppZz\Http\TelegramBotApi;
use AppZz\Http\CurlClient;
use AppZz\Helpers\Arr;

/**
 * Request instance
 */
class Request {

    const ENDPOINT = 'https://api.telegram.org/bot%s/%s';
    const UA       = 'AppZz Telegram Client';

    private $_chat_id;
    private $_token;
    private $_theme_id;
    private $_proxy;
    private $_timeout = 5;
    private $_result;

    protected $_method;
    protected $_payload = [];

	protected function __construct (array $input = [])
    {
        extract($input);

        if ( ! empty ($chat_id)) {
            $this->_chat_id = $chat_id;
        }

        if ( ! empty ($token)) {
            $this->_token = $token;
        }

        if ( ! empty ($theme_id)) {
            $this->_theme_id = $theme_id;
        }
	}

    public static function message ($input) : Message
    {
        return new Message ($input);
    }

    public static function photo ($input) : Photo
    {
        return new Photo ($input);
    }

    public static function gallery ($input) : Gallery
    {
        return new Gallery ($input);
    }

    public function proxy (array $proxy = []) : Request
    {
        $this->_proxy = $proxy;
        return $this;
    }

    public function timeout (int $timeout = 10) : Request
    {
        $this->_timeout = $timeout;
        return $this;
    }

    public function token (string $token = '') : Request
    {
        if ( ! empty ($token)) {
            $this->_token = $token;
        }

        return $this;
    }

    public function chat_id (?int $chat_id = 0) : Request
    {
        if ( ! empty ($chat_id)) {
            $this->_chat_id = $chat_id;
        }

        return $this;
    }

    public function theme_id (?int $theme_id = 0) : Request
    {
        $this->_theme_id = $theme_id;
        return $this;
    }

    public static function escape_text (?string $text = '') : string
    {
        return str_replace (["\n", "_", "*", "[", "]", "(", ")", "~", "`", ">", "#", "+", "-", "=", "|", "{", "}", ".", "!"], [chr(10), "\_", "\*", "\[", "\]", "\(", "\)", "\~", "\`", "\>", "\#", "\+", "\-", "\=", "\|", "\{", "\}", "\.", "\!"], $text);
    }

    public function get_result ()
    {
        return $this->_result;
    }

    protected function _send () : bool
    {
        $this->_result = [];

        if (empty($this->_chat_id)) {
            throw new \InvalidArgumentException ('Chat Id not specified');
        }

        if (empty($this->_token)) {
            throw new \InvalidArgumentException ('Token not specified');
        }

        $endpoint = sprintf (Message::ENDPOINT, $this->_token, $this->_method);
        $this->_payload = array_merge ($this->_payload, ['message_thread_id'=>$this->_theme_id, 'chat_id'=>$this->_chat_id]);

        $request = CurlClient::post($endpoint, $this->_payload)
                        ->timeout($this->_timeout)
                        ->json()
                        ->user_agent(Request::UA)
                        ->accept('gzip', 'json');

        if ( ! empty ($this->_proxy)) {
            $request->proxy(Arr::get($this->_proxy, 'host', ''), $this->_proxy);
        }

        $response = $request->send();
        unset ($this->_payload);

        if ($response->get_status() === 200) {
            $this->_result = $response->get_body();
            return (intval(Arr::get ($this->_result, 'ok')) === 1);
        }

        return FALSE;
    }
}
