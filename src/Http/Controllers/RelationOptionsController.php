<?php

declare(strict_types=1);

namespace SaddlePHP\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RelationOptionsController extends Controller
{
    public function __invoke(Request $request, string $resourceKey, string $record, string $relation, string $field): JsonResponse
    {
        $resource = $this->resolveResource($resourceKey);
        $parent = $this->resolveRecord($request, $resource, $record);
        abort_unless($resource::allows('view', $parent), 403);

        $manager = $this->resolveRelationManager($resource, $relation);
        abort_unless(
            $manager::allows($parent, 'create') || $manager::allows($parent, 'update', $manager::newRelatedFor($parent)),
            403,
        );

        return $this->optionsResponse($request, $manager::makeForm($parent), $field);
    }
}
