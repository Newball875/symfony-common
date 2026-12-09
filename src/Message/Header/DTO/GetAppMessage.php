<?php

namespace Newball\Common\Message\Header\DTO;

use Newball\Common\Message\DTOMessage;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends DTOMessage<string>
 * @method static static message(Request $request)
 */
readonly class GetAppMessage extends DTOMessage {
	protected function __construct(private Request $request){
		parent::__construct();
	}

	public function getRequest(): Request {
		return $this->request;
	}
}