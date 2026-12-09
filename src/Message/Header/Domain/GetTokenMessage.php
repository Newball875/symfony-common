<?php

namespace Newball\Common\Message\Header\Domain;

use Newball\Common\Message\DomainMessage;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends DomainMessage<string>
 * @method static static message(Request $request)
 */
readonly class GetTokenMessage extends DomainMessage {
	protected function __construct(private Request $request){
		parent::__construct();
	}

	public function getRequest(): Request {
		return $this->request;
	}
}