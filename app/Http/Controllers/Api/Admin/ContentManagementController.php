<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\CarouselSlide;
use App\Models\HomeSection;
use App\Models\SitePage;
use App\Models\Stat;
use App\Services\HtmlSanitizer;
use App\Services\MediaService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ContentManagementController extends Controller
{
    private const MODULES = [
        'carousel-slides' => [CarouselSlide::class, 'carousel.manage', 'carousel'],
        'banners' => [Banner::class, 'banners.manage', 'banners'],
        'stats' => [Stat::class, 'stats.manage', null],
    ];

    public function index(string $module): JsonResponse
    {
        [$model, $permission] = $this->module($module);
        $this->authorize('manage', $model);
        $query = $model::query();
        if ($module === 'banners') $query->when(request('placement'), fn ($q, $p) => $q->where('placement', $p));
        if (request()->has('is_active')) $query->where('is_active', filter_var(request('is_active'), FILTER_VALIDATE_BOOLEAN));
        if (request()->filled('search')) $query->where($module === 'stats' ? 'label' : 'title', 'like', '%'.addcslashes((string) request('search'), '%_\\').'%');
        $rows = $query->orderBy('sort_order')->paginate(min(48, max(1, (int) request('per_page', 15))));
        $rows->getCollection()->transform(fn ($row) => $this->publicImage($row));
        return ApiResponse::paginated(JsonResource::collection($rows), ucfirst($module).' retrieved successfully.');
    }

    public function store(Request $request, string $module, MediaService $media): JsonResponse
    {
        [$model] = $this->module($module); $this->authorize('manage', $model);
        $data = $this->validateModule($request, $module);
        if ($request->hasFile('image')) $data['image'] = $media->store($request->file('image'), $module);
        $record = $model::create($data);
        return ApiResponse::success($this->publicImage($record), ucfirst($module).' created successfully.', 201);
    }

    public function show(int $id, string $module): JsonResponse
    {
        [$model] = $this->module($module); $this->authorize('manage', $model);
        return ApiResponse::success($this->publicImage($model::findOrFail($id)), ucfirst($module).' retrieved successfully.');
    }

    public function update(Request $request, int $id, string $module, MediaService $media): JsonResponse
    {
        [$model] = $this->module($module); $this->authorize('manage', $model);
        $record = $model::findOrFail($id); $data = $this->validateModule($request, $module, $record);
        if ($request->hasFile('image')) $data['image'] = $media->replace($record->image, $request->file('image'), $module);
        else unset($data['image']);
        $record->update($data);
        return ApiResponse::success($this->publicImage($record->fresh()), ucfirst($module).' updated successfully.');
    }

    public function destroy(int $id, string $module, MediaService $media): JsonResponse
    {
        [$model] = $this->module($module); $this->authorize('manage', $model);
        $record = $model::findOrFail($id); if (isset($record->image)) $media->delete($record->image); $record->delete();
        return ApiResponse::success(message: ucfirst($module).' deleted successfully.');
    }

    public function reorder(Request $request, string $module): JsonResponse
    {
        [$model] = $this->module($module); $this->authorize('manage', $model);
        abort_unless(in_array($module, ['carousel-slides','banners','stats'], true), 404);
        $ids = $request->validate(['ids'=>['required','array'], 'ids.*'=>['integer','distinct',Rule::exists((new $model)->getTable(),'id')]])['ids'];
        foreach ($ids as $order => $id) $model::whereKey($id)->update(['sort_order'=>$order + 1]);
        return ApiResponse::success(message: ucfirst($module).' reordered successfully.');
    }

    private function module(string $module): array { abort_unless(isset(self::MODULES[$module]), 404); return self::MODULES[$module]; }
    private function publicImage($record) { if (isset($record->image)) $record->setAttribute('image', app(MediaService::class)->url($record->image)); return $record; }

    private function validateModule(Request $request, string $module, $record = null): array
    {
        $rules = match ($module) {
            'carousel-slides' => ['title'=>['required','string','max:150'],'subtitle'=>['nullable','string','max:255'],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],'link_url'=>['nullable','string','max:255','regex:/^(\/|https?:\/\/)/i'],'button_label'=>['nullable','string','max:60'],'sort_order'=>['sometimes','integer','min:0'],'is_active'=>['sometimes','boolean']],
            'banners' => ['placement'=>['required',Rule::in(['home_sidebar','posts_sidebar'])],'title'=>['nullable','string','max:150'],'image'=>[$record ? 'sometimes' : 'required','image','mimes:jpg,jpeg,png,webp','max:4096'],'link_url'=>['nullable','string','max:255','regex:/^(\/|https?:\/\/)/i'],'open_in_new_tab'=>['sometimes','boolean'],'sort_order'=>['sometimes','integer','min:0'],'is_active'=>['sometimes','boolean']],
            default => ['label'=>['required','string','max:120'],'value'=>['required','string','max:40'],'icon'=>['nullable',Rule::in(config('site.icons'))],'sort_order'=>['sometimes','integer','min:0'],'is_active'=>['sometimes','boolean']],
        };
        $data = Validator::make($request->all(), $rules)->validate();
        if (isset($data['image']) && ! $request->hasFile('image')) unset($data['image']);
        return $data;
    }

    public function sections(): JsonResponse { $this->authorize('manage', HomeSection::class); return ApiResponse::success(HomeSection::orderBy('sort_order')->get(), 'Homepage sections retrieved successfully.'); }
    public function updateSection(Request $request, string $key): JsonResponse
    {
        $this->authorize('manage', HomeSection::class); $row = HomeSection::where('key',$key)->firstOrFail();
        $data = $request->validate(['title'=>['sometimes','required','string','max:150'],'highlight'=>['nullable','string','max:80'],'subtitle'=>['nullable','string','max:255'],'item_limit'=>['nullable','integer','min:1','max:24'],'config'=>['sometimes','array'],'config.source'=>['sometimes',Rule::in(['featured','latest'])],'config.category_slug'=>['nullable','string','exists:product_categories,slug'],'config.about_title'=>['nullable','string','max:80'],'config.about_highlight'=>['nullable','string','max:80'],'config.include_posts'=>['sometimes','boolean'],'config.include_products'=>['sometimes','boolean'],'is_visible'=>['sometimes','boolean'],'sort_order'=>['sometimes','integer','min:0']]);
        $row->update($data); return ApiResponse::success($row->fresh(), 'Homepage section updated successfully.');
    }
    public function page(string $slug): JsonResponse { $this->authorize('manage', SitePage::class); abort_unless(in_array($slug,['about','quality','clients'],true),404); $page=SitePage::where('slug',$slug)->firstOrFail(); $page->setAttribute('hero_image',app(MediaService::class)->url($page->hero_image)); return ApiResponse::success($page, 'Page retrieved successfully.'); }
    public function updatePage(Request $request, string $slug, MediaService $media, HtmlSanitizer $sanitizer): JsonResponse
    {
        $this->authorize('manage', SitePage::class); abort_unless(in_array($slug,['about','quality','clients'],true),404); $page=SitePage::where('slug',$slug)->firstOrFail();
        if (is_string($request->input('sections'))) $request->merge(['sections' => json_decode($request->input('sections'), true)]);
        $data=$request->validate(['title'=>['required','string','max:150'],'subtitle'=>['nullable','string','max:255'],'hero_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],'body'=>['nullable','string'],'sections'=>['nullable','array'],'sections.*'=>['array'],'sections.*.*'=>['array:title,text,icon','max:10'],'sections.*.*.title'=>['required_with:sections.*.*','string','max:120'],'sections.*.*.text'=>['required_with:sections.*.*','string','max:600'],'sections.*.*.icon'=>['nullable',Rule::in(config('site.icons'))],'meta_title'=>['nullable','string','max:255'],'meta_description'=>['nullable','string','max:300']]);
        $this->validatePageSections($slug,$data['sections'] ?? []);
        if ($request->hasFile('hero_image')) $data['hero_image']=$media->replace($page->hero_image,$request->file('hero_image'),'pages'); else unset($data['hero_image']);
        $data['body']=$sanitizer->clean($data['body'] ?? ''); $page->update($data);
        $page=$page->fresh(); $page->setAttribute('hero_image',app(MediaService::class)->url($page->hero_image));
        return ApiResponse::success($page, 'Page updated successfully.');
    }
    private function validatePageSections(string $slug,array $sections): void
    {
        $allowed=['about'=>['highlights','services','values'],'quality'=>['process_steps','commitments'],'clients'=>[]][$slug];
        abort_if(array_diff(array_keys($sections),$allowed),422,'Unknown section key.');
        $limits=['highlights'=>8,'services'=>8,'values'=>6,'process_steps'=>10,'commitments'=>8];
        foreach($sections as $key=>$items) abort_if(count($items)>$limits[$key],422,"Too many items in {$key}.");
    }
}
