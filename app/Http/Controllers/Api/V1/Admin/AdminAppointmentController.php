<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Repositories\AppointmentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminAppointmentController extends Controller
{
    public function __construct(
        protected AppointmentRepository $repository,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $status = $request->query('status');
        $list = $this->repository->adminList(is_string($status) ? $status : null)->paginate(40);

        return AppointmentResource::collection($list);
    }
}
