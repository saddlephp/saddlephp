<?php

declare(strict_types=1);

namespace SaddlePHP\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResourceOptionsController extends Controller
{
    public function __invoke(Request $request, string $resourceKey, string $field): JsonResponse
    {
        $resource = $this->resolveResource($resourceKey);
        // The picker only feeds the create and edit forms. A fresh model stands
        // in for "may update some record" since no record is in scope here.
        abort_unless(
            $resource::allows('create') || $resource::allows('update', $resource::newModel()),
            403,
        );

        return $this->optionsResponse($request, $resource::makeForm(), $field);
    }
}
