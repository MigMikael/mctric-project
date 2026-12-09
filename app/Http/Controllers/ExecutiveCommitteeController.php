<?php

namespace App\Http\Controllers;

use App\ExecutiveCommittee;
use App\Image;
use App\Traits\ImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExecutiveCommitteeController extends Controller
{
    use ImageTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $executiveCommittees = ExecutiveCommittee::where('display', true)
            ->orderBy('priority', 'asc')
            ->get();

        return view('executiveCommittees.index', [
            'executiveCommittees' => $executiveCommittees
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->query('query');

        $executiveCommittees = ExecutiveCommittee::when($query, function ($q) use ($query) {
            $q->where(function ($sub) use ($query) {
                $sub->where('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhere('first_name_th', 'like', "%{$query}%")
                    ->orWhere('last_name_th', 'like', "%{$query}%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$query}%"])
                    ->orWhereRaw("CONCAT(first_name_th, ' ', last_name_th) LIKE ?", ["%{$query}%"]);
            });
        })
            ->paginate(10)
            ->appends(['query' => $query]);

        return view('dashboard', [
            'businesses' => [],
            'clients' => [],
            'awards' => [],
            'careers' => [],
            'management' => [],
            'executiveCommittees' => $executiveCommittees,
            'news' => [],
            'users' => [],
            'activeTab' => 'executive-committees',
            'inProgressCount' => null,
            'completeCount' => null,
            'search' => $query
        ]);
    }

    public function attemptSearch(Request $request)
    {
        $request = $request->all();
        $query = $request['query'];

        return redirect("/executive-committees/search?query=" . $query);
    }

    public function sort()
    {
        $executiveCommittees = ExecutiveCommittee::orderBy('priority', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return response(view('executive-committee.sort', [
            'executiveCommittees' => $executiveCommittees
        ]));
    }

    public function storeSort(Request $request)
    {
        $data = $request->validate([
            'order' => 'required|array|min:1',
            'order.*' => 'required|integer|min:1|distinct',
        ]);

        // เทียบ ID เป็นข้อความเหมือนกันทั้งสองฝั่ง
        $orderedIds = array_map('strval', array_values($data['order']));

        DB::transaction(function () use ($orderedIds) {
            $executiveCommittees = ExecutiveCommittee::orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $currentIds = array_map('strval', $executiveCommittees->keys()->all());

            if (
                count($orderedIds) !== count($currentIds) ||
                array_diff($currentIds, $orderedIds) ||
                array_diff($orderedIds, $currentIds)
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'order' => 'จำนวนคณะกรรมการเปลี่ยนแปลงไป กรุณาลองใหม่อีกครั้ง',
                ]);
            }

            foreach ($orderedIds as $index => $id) {
                $executiveCommittee = $executiveCommittees->get($id);
                $executiveCommittee->priority = $index + 1;

                if (!$executiveCommittee->save()) {
                    throw new \RuntimeException('ไม่สามารถบันทึกการจัดลำดับได้ กรุณาลองใหม่อีกครั้ง');
                }
            }
        });

        return redirect()->action('HomeController@dashboardExecutiveCommittee');
    }

    public function create()
    {
        return response(view('executive-committee.create'));
    }

    public function store(Request $request)
    {
        $executiveCommittee = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'first_name_th' => 'required|string|max:255',
            'last_name_th' => 'required|string|max:255',
            'job_title_th' => 'required|string|max:255',
            'display' => 'required|boolean',
            'cropped_image' => 'required|string',
        ], [
            'cropped_image.required' => 'กรุณาอัปโหลดรูปโปรไฟล์',
            'cropped_image.string' => 'ข้อมูลรูปโปรไฟล์ไม่ถูกต้อง',
        ]);

        $croppedImage = $executiveCommittee['cropped_image'];
        unset($executiveCommittee['cropped_image']);

        $image = $this->storeCropperImage($croppedImage);
        $executiveCommittee['image_id'] = $image->id;

        $executiveCommittee['priority'] = (int) ExecutiveCommittee::max('priority') + 1;

        ExecutiveCommittee::create($executiveCommittee);

        return redirect()->action("HomeController@dashboardExecutiveCommittee");
    }

    public function show($id)
    {
        $executiveCommittee = ExecutiveCommittee::findOrFail($id);
        return view('executive-committee.show', ['executiveCommittee' => $executiveCommittee]);
    }

    public function edit($id)
    {
        $executiveCommittee = ExecutiveCommittee::findOrFail($id);

        return view('executive-committee.edit', [
            'executiveCommittee' => $executiveCommittee
        ]);
    }

    public function update(Request $request, $id)
    {
        $executiveCommittee = ExecutiveCommittee::findOrFail($id);

        $updateexecutiveCommittee = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'first_name_th' => 'required|string|max:255',
            'last_name_th' => 'required|string|max:255',
            'job_title_th' => 'required|string|max:255',
            'display' => 'required|boolean',
            'cropped_image' => 'nullable|string',
        ]);

        $croppedImage = $updateexecutiveCommittee['cropped_image'] ?? null;
        unset($updateexecutiveCommittee['cropped_image']);

        $oldImageId = null;

        if ($croppedImage !== null && $croppedImage !== '') {
            $oldImageId = $executiveCommittee->image_id;
            $image = $this->storeCropperImage($croppedImage);
            $updateexecutiveCommittee['image_id'] = $image->id;
        }

        $updateexecutiveCommitteeResult = $executiveCommittee->update($updateexecutiveCommittee);

        if ($updateexecutiveCommitteeResult && $oldImageId !== null) {
            $this->deleteImageIfUnused($oldImageId);
        }

        return redirect()->action('HomeController@dashboardExecutiveCommittee');
    }

    public function destroy($id)
    {
        $executiveCommittee = ExecutiveCommittee::findOrFail($id);
        $oldImageId = $executiveCommittee->image_id;

        $deleteexecutiveCommitteeResult = $executiveCommittee->delete();

        if ($deleteexecutiveCommitteeResult && $oldImageId !== null) {
            $this->deleteImageIfUnused($oldImageId);
        }

        return redirect()->action('HomeController@dashboardExecutiveCommittee');
    }

    private function storeCropperImage(string $croppedImage)
    {
        $parts = explode(',', $croppedImage, 2);

        $binary = isset($parts[1])
            ? base64_decode($parts[1], true)
            : false;

        $imageInfo = $binary !== false
            ? @getimagesizefromstring($binary)
            : false;

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (
            $imageInfo === false ||
            !isset($extensions[$imageInfo['mime']])
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'cropped_image' => 'ข้อมูลรูปภาพไม่ถูกต้อง',
            ]);
        }

        $mime = $imageInfo['mime'];
        $fileName = 'executive-committee-profile.' . $extensions[$mime];
        $temporaryPath = tempnam(sys_get_temp_dir(), 'executive_committee_');

        if ($temporaryPath === false) {
            throw new \RuntimeException('Unable to create temporary image.');
        }

        try {
            if (file_put_contents($temporaryPath, $binary) !== strlen($binary)) {
                throw new \RuntimeException('Unable to write temporary image.');
            }

            $file = new \Illuminate\Http\UploadedFile(
                $temporaryPath,
                $fileName,
                $mime,
                UPLOAD_ERR_OK,
                true
            );

            return $this->storeImage($file, '');
        } finally {
            if (is_file($temporaryPath)) {
                unlink($temporaryPath);
            }
        }
    }

    private function deleteImageIfUnused($imageId)
    {
        $image = Image::find($imageId);

        if (!$image) {
            return;
        }

        $fileName = $image->name;

        if ($image->delete()) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($fileName);
        }
    }
}
