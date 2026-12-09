<?php

namespace Newball\Common\Service;

use Newball\Common\Exception\Exception;
use Newball\Common\Message\Header as HeaderMessage;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

class HeaderService extends AbstractService {
	private string $tokenName;
	private string $tokenId;
	private string $tokenApp;

	public function __construct(
		string $tokenName,
		string $tokenId,
		string $tokenApp
	){
		$this->tokenName = $tokenName;
		$this->tokenId = $tokenId;
		$this->tokenApp = $tokenApp;
	}

	#[AsMessageHandler]
	public function getId(HeaderMessage\Domain\GetIdMessage $message): int{
		$request = $message->getRequest();
		$id = $request->headers->get($this->tokenId);
		if($id === null){
			throw Exception::noDataHeader("Id de l'utilisateur manquant dans les headers");
		}
		return intval($id);
	}

	#[AsMessageHandler]
	public function getApp(HeaderMessage\DTO\GetAppMessage|HeaderMessage\Domain\GetAppMessage $message): string{
		$request = $message->getRequest();
		return $request->headers->get($this->tokenApp) ?? "";
	}

	#[AsMessageHandler]
	public function getUserAgent(HeaderMessage\DTO\GetUserAgentMessage $message): string{
		return strtolower($message->getRequest()->headers->get("User-Agent", ""));
	}

	#[AsMessageHandler]
	public function getToken(HeaderMessage\Domain\GetTokenMessage $message): ?string{
		$request = $message->getRequest();
		return $request->headers->get($this->tokenName) ?? "";
	}
}