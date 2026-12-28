<?php

declare(strict_types=1);

namespace Vestige\Tests\Http;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\HttpStatus;

#[CoversClass(HttpStatus::class)]
final class HttpStatusTest extends TestCase
{
    /**
     * The IANA HTTP status code registry, without unused, temporary and obsoleted codes.
     *
     * @return iterable<string, array{HttpStatus, int, string}>
     */
    public static function registry(): iterable
    {
        yield '100' => [HttpStatus::Continue, 100, 'Continue'];
        yield '101' => [HttpStatus::SwitchingProtocols, 101, 'Switching Protocols'];
        yield '102' => [HttpStatus::Processing, 102, 'Processing'];
        yield '103' => [HttpStatus::EarlyHints, 103, 'Early Hints'];
        yield '200' => [HttpStatus::Ok, 200, 'OK'];
        yield '201' => [HttpStatus::Created, 201, 'Created'];
        yield '202' => [HttpStatus::Accepted, 202, 'Accepted'];
        yield '203' => [HttpStatus::NonAuthoritativeInformation, 203, 'Non-Authoritative Information'];
        yield '204' => [HttpStatus::NoContent, 204, 'No Content'];
        yield '205' => [HttpStatus::ResetContent, 205, 'Reset Content'];
        yield '206' => [HttpStatus::PartialContent, 206, 'Partial Content'];
        yield '207' => [HttpStatus::MultiStatus, 207, 'Multi-Status'];
        yield '208' => [HttpStatus::AlreadyReported, 208, 'Already Reported'];
        yield '226' => [HttpStatus::ImUsed, 226, 'IM Used'];
        yield '300' => [HttpStatus::MultipleChoices, 300, 'Multiple Choices'];
        yield '301' => [HttpStatus::MovedPermanently, 301, 'Moved Permanently'];
        yield '302' => [HttpStatus::Found, 302, 'Found'];
        yield '303' => [HttpStatus::SeeOther, 303, 'See Other'];
        yield '304' => [HttpStatus::NotModified, 304, 'Not Modified'];
        yield '305' => [HttpStatus::UseProxy, 305, 'Use Proxy'];
        yield '307' => [HttpStatus::TemporaryRedirect, 307, 'Temporary Redirect'];
        yield '308' => [HttpStatus::PermanentRedirect, 308, 'Permanent Redirect'];
        yield '400' => [HttpStatus::BadRequest, 400, 'Bad Request'];
        yield '401' => [HttpStatus::Unauthorized, 401, 'Unauthorized'];
        yield '402' => [HttpStatus::PaymentRequired, 402, 'Payment Required'];
        yield '403' => [HttpStatus::Forbidden, 403, 'Forbidden'];
        yield '404' => [HttpStatus::NotFound, 404, 'Not Found'];
        yield '405' => [HttpStatus::MethodNotAllowed, 405, 'Method Not Allowed'];
        yield '406' => [HttpStatus::NotAcceptable, 406, 'Not Acceptable'];
        yield '407' => [HttpStatus::ProxyAuthenticationRequired, 407, 'Proxy Authentication Required'];
        yield '408' => [HttpStatus::RequestTimeout, 408, 'Request Timeout'];
        yield '409' => [HttpStatus::Conflict, 409, 'Conflict'];
        yield '410' => [HttpStatus::Gone, 410, 'Gone'];
        yield '411' => [HttpStatus::LengthRequired, 411, 'Length Required'];
        yield '412' => [HttpStatus::PreconditionFailed, 412, 'Precondition Failed'];
        yield '413' => [HttpStatus::ContentTooLarge, 413, 'Content Too Large'];
        yield '414' => [HttpStatus::UriTooLong, 414, 'URI Too Long'];
        yield '415' => [HttpStatus::UnsupportedMediaType, 415, 'Unsupported Media Type'];
        yield '416' => [HttpStatus::RangeNotSatisfiable, 416, 'Range Not Satisfiable'];
        yield '417' => [HttpStatus::ExpectationFailed, 417, 'Expectation Failed'];
        yield '421' => [HttpStatus::MisdirectedRequest, 421, 'Misdirected Request'];
        yield '422' => [HttpStatus::UnprocessableContent, 422, 'Unprocessable Content'];
        yield '423' => [HttpStatus::Locked, 423, 'Locked'];
        yield '424' => [HttpStatus::FailedDependency, 424, 'Failed Dependency'];
        yield '425' => [HttpStatus::TooEarly, 425, 'Too Early'];
        yield '426' => [HttpStatus::UpgradeRequired, 426, 'Upgrade Required'];
        yield '428' => [HttpStatus::PreconditionRequired, 428, 'Precondition Required'];
        yield '429' => [HttpStatus::TooManyRequests, 429, 'Too Many Requests'];
        yield '431' => [HttpStatus::RequestHeaderFieldsTooLarge, 431, 'Request Header Fields Too Large'];
        yield '451' => [HttpStatus::UnavailableForLegalReasons, 451, 'Unavailable For Legal Reasons'];
        yield '500' => [HttpStatus::InternalServerError, 500, 'Internal Server Error'];
        yield '501' => [HttpStatus::NotImplemented, 501, 'Not Implemented'];
        yield '502' => [HttpStatus::BadGateway, 502, 'Bad Gateway'];
        yield '503' => [HttpStatus::ServiceUnavailable, 503, 'Service Unavailable'];
        yield '504' => [HttpStatus::GatewayTimeout, 504, 'Gateway Timeout'];
        yield '505' => [HttpStatus::HttpVersionNotSupported, 505, 'HTTP Version Not Supported'];
        yield '506' => [HttpStatus::VariantAlsoNegotiates, 506, 'Variant Also Negotiates'];
        yield '507' => [HttpStatus::InsufficientStorage, 507, 'Insufficient Storage'];
        yield '508' => [HttpStatus::LoopDetected, 508, 'Loop Detected'];
        yield '511' => [HttpStatus::NetworkAuthenticationRequired, 511, 'Network Authentication Required'];
    }

    /**
     * Status, isRedirection, isClientError, isServerError, isError: the first and last case of each class.
     *
     * @return iterable<string, array{HttpStatus, bool, bool, bool, bool}>
     */
    public static function statusClasses(): iterable
    {
        yield '100' => [HttpStatus::Continue, false, false, false, false];
        yield '103' => [HttpStatus::EarlyHints, false, false, false, false];
        yield '200' => [HttpStatus::Ok, false, false, false, false];
        yield '226' => [HttpStatus::ImUsed, false, false, false, false];
        yield '300' => [HttpStatus::MultipleChoices, true, false, false, false];
        yield '308' => [HttpStatus::PermanentRedirect, true, false, false, false];
        yield '400' => [HttpStatus::BadRequest, false, true, false, true];
        yield '451' => [HttpStatus::UnavailableForLegalReasons, false, true, false, true];
        yield '500' => [HttpStatus::InternalServerError, false, false, true, true];
        yield '511' => [HttpStatus::NetworkAuthenticationRequired, false, false, true, true];
    }

    #[Test]
    #[DataProvider('registry')]
    public function cases_match_the_registry(HttpStatus $status, int $code, string $reasonPhrase): void
    {
        self::assertSame($code, $status->value);
        self::assertSame($reasonPhrase, $status->reasonPhrase());
    }

    #[Test]
    public function every_case_is_in_the_registry_table(): void
    {
        self::assertCount(count(HttpStatus::cases()), iterator_to_array(self::registry()));
    }

    #[Test]
    #[DataProvider('statusClasses')]
    public function classifies_the_status(
        HttpStatus $status,
        bool $isRedirection,
        bool $isClientError,
        bool $isServerError,
        bool $isError,
    ): void {
        self::assertSame($isRedirection, $status->isRedirection());
        self::assertSame($isClientError, $status->isClientError());
        self::assertSame($isServerError, $status->isServerError());
        self::assertSame($isError, $status->isError());
    }
}
