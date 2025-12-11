<?php

// SliderIndex
use App\Filament\Admin\Resources\AnnualReportResource\Api\Handlers\CreateHandler as AnnualReportCreateHandler;
use App\Filament\Admin\Resources\AnnualReportResource\Api\Handlers\DeleteHandler as AnnualReportDeleteHandler;
use App\Filament\Admin\Resources\AnnualReportResource\Api\Handlers\DetailHandler as AnnualReportDetailHandler;
use App\Filament\Admin\Resources\AnnualReportResource\Api\Handlers\PaginationHandler as AnnualReportPaginationHandler;
use App\Filament\Admin\Resources\AnnualReportResource\Api\Handlers\UpdateHandler as AnnualReportUpdateHandler;
// VideoLocalIndex
use App\Filament\Admin\Resources\CompanysDisclosureResource\Api\Handlers\CreateHandler as CompanysDisclosureCreateHandler;
use App\Filament\Admin\Resources\CompanysDisclosureResource\Api\Handlers\DeleteHandler as CompanysDisclosureDeleteHandler;
use App\Filament\Admin\Resources\CompanysDisclosureResource\Api\Handlers\DetailHandler as CompanysDisclosureDetailHandler;
use App\Filament\Admin\Resources\CompanysDisclosureResource\Api\Handlers\PaginationHandler as CompanysDisclosurePaginationHandler;
use App\Filament\Admin\Resources\CompanysDisclosureResource\Api\Handlers\UpdateHandler as CompanysDisclosureUpdateHandler;
// Syrup
use App\Filament\Admin\Resources\CompanysProspectusResource\Api\Handlers\CreateHandler as CompanysProspectusCreateHandler;
use App\Filament\Admin\Resources\CompanysProspectusResource\Api\Handlers\DeleteHandler as CompanysProspectusDeleteHandler;
use App\Filament\Admin\Resources\CompanysProspectusResource\Api\Handlers\DetailHandler as CompanysProspectusDetailHandler;
use App\Filament\Admin\Resources\CompanysProspectusResource\Api\Handlers\PaginationHandler as CompanysProspectusPaginationHandler;
use App\Filament\Admin\Resources\CompanysProspectusResource\Api\Handlers\UpdateHandler as CompanysProspectusUpdateHandler;
// Sauce
use App\Filament\Admin\Resources\CreamerResource\Api\Handlers\CreateHandler as CreamerCreateHandler;
use App\Filament\Admin\Resources\CreamerResource\Api\Handlers\DeleteHandler as CreamerDeleteHandler;
use App\Filament\Admin\Resources\CreamerResource\Api\Handlers\DetailHandler as CreamerDetailHandler;
use App\Filament\Admin\Resources\CreamerResource\Api\Handlers\PaginationHandler as CreamerPaginationHandler;
use App\Filament\Admin\Resources\CreamerResource\Api\Handlers\UpdateHandler as CreamerUpdateHandler;
// Frappe
use App\Filament\Admin\Resources\CSRInformationResource\Api\Handlers\CreateHandler as CSRInformationCreateHandler;
use App\Filament\Admin\Resources\CSRInformationResource\Api\Handlers\DeleteHandler as CSRInformationDeleteHandler;
use App\Filament\Admin\Resources\CSRInformationResource\Api\Handlers\DetailHandler as CSRInformationDetailHandler;
use App\Filament\Admin\Resources\CSRInformationResource\Api\Handlers\PaginationHandler as CSRInformationPaginationHandler;
use App\Filament\Admin\Resources\CSRInformationResource\Api\Handlers\UpdateHandler as CSRInformationUpdateHandler;
// Fruitmix
use App\Filament\Admin\Resources\FinancialReportResource\Api\Handlers\CreateHandler as FinancialReportCreateHandler;
use App\Filament\Admin\Resources\FinancialReportResource\Api\Handlers\DeleteHandler as FinancialReportDeleteHandler;
use App\Filament\Admin\Resources\FinancialReportResource\Api\Handlers\DetailHandler as FinancialReportDetailHandler;
use App\Filament\Admin\Resources\FinancialReportResource\Api\Handlers\PaginationHandler as FinancialReportPaginationHandler;
use App\Filament\Admin\Resources\FinancialReportResource\Api\Handlers\UpdateHandler as FinancialReportUpdateHandler;
// Lavazza
use App\Filament\Admin\Resources\FrappeResource\Api\Handlers\CreateHandler as FrappeCreateHandler;
use App\Filament\Admin\Resources\FrappeResource\Api\Handlers\DeleteHandler as FrappeDeleteHandler;
use App\Filament\Admin\Resources\FrappeResource\Api\Handlers\DetailHandler as FrappeDetailHandler;
use App\Filament\Admin\Resources\FrappeResource\Api\Handlers\PaginationHandler as FrappePaginationHandler;
use App\Filament\Admin\Resources\FrappeResource\Api\Handlers\UpdateHandler as FrappeUpdateHandler;
// Lavazza2
use App\Filament\Admin\Resources\FruitmixResource\Api\Handlers\CreateHandler as FruitmixCreateHandler;
use App\Filament\Admin\Resources\FruitmixResource\Api\Handlers\DeleteHandler as FruitmixDeleteHandler;
use App\Filament\Admin\Resources\FruitmixResource\Api\Handlers\DetailHandler as FruitmixDetailHandler;
use App\Filament\Admin\Resources\FruitmixResource\Api\Handlers\PaginationHandler as FruitmixPaginationHandler;
use App\Filament\Admin\Resources\FruitmixResource\Api\Handlers\UpdateHandler as FruitmixUpdateHandler;
// Lavazza3
use App\Filament\Admin\Resources\GeneralMeetingResource\Api\Handlers\CreateHandler as GeneralMeetingCreateHandler;
use App\Filament\Admin\Resources\GeneralMeetingResource\Api\Handlers\DeleteHandler as GeneralMeetingDeleteHandler;
use App\Filament\Admin\Resources\GeneralMeetingResource\Api\Handlers\DetailHandler as GeneralMeetingDetailHandler;
use App\Filament\Admin\Resources\GeneralMeetingResource\Api\Handlers\PaginationHandler as GeneralMeetingPaginationHandler;
use App\Filament\Admin\Resources\GeneralMeetingResource\Api\Handlers\UpdateHandler as GeneralMeetingUpdateHandler;
// Milklab
use App\Filament\Admin\Resources\IPilot2Resource\Api\Handlers\CreateHandler as IPilot2CreateHandler;
use App\Filament\Admin\Resources\IPilot2Resource\Api\Handlers\DeleteHandler as IPilot2DeleteHandler;
use App\Filament\Admin\Resources\IPilot2Resource\Api\Handlers\DetailHandler as IPilot2DetailHandler;
use App\Filament\Admin\Resources\IPilot2Resource\Api\Handlers\PaginationHandler as IPilot2PaginationHandler;
use App\Filament\Admin\Resources\IPilot2Resource\Api\Handlers\UpdateHandler as IPilot2UpdateHandler;
// Dreamy Creamer
use App\Filament\Admin\Resources\IPilot3Resource\Api\Handlers\CreateHandler as IPilot3CreateHandler;
use App\Filament\Admin\Resources\IPilot3Resource\Api\Handlers\DeleteHandler as IPilot3DeleteHandler;
use App\Filament\Admin\Resources\IPilot3Resource\Api\Handlers\DetailHandler as IPilot3DetailHandler;
use App\Filament\Admin\Resources\IPilot3Resource\Api\Handlers\PaginationHandler as IPilot3PaginationHandler;
use App\Filament\Admin\Resources\IPilot3Resource\Api\Handlers\UpdateHandler as IPilot3UpdateHandler;
// NonDreamy Creamer
use App\Filament\Admin\Resources\IPilot4Resource\Api\Handlers\CreateHandler as IPilot4CreateHandler;
use App\Filament\Admin\Resources\IPilot4Resource\Api\Handlers\DeleteHandler as IPilot4DeleteHandler;
use App\Filament\Admin\Resources\IPilot4Resource\Api\Handlers\DetailHandler as IPilot4DetailHandler;
use App\Filament\Admin\Resources\IPilot4Resource\Api\Handlers\PaginationHandler as IPilot4PaginationHandler;
use App\Filament\Admin\Resources\IPilot4Resource\Api\Handlers\UpdateHandler as IPilot4UpdateHandler;
// LinkYT Dreamy
use App\Filament\Admin\Resources\IPilot5Resource\Api\Handlers\CreateHandler as IPilot5CreateHandler;
use App\Filament\Admin\Resources\IPilot5Resource\Api\Handlers\DeleteHandler as IPilot5DeleteHandler;
use App\Filament\Admin\Resources\IPilot5Resource\Api\Handlers\DetailHandler as IPilot5DetailHandler;
use App\Filament\Admin\Resources\IPilot5Resource\Api\Handlers\PaginationHandler as IPilot5PaginationHandler;
use App\Filament\Admin\Resources\IPilot5Resource\Api\Handlers\UpdateHandler as IPilot5UpdateHandler;
// JTC Blender 1
use App\Filament\Admin\Resources\IPilot6Resource\Api\Handlers\CreateHandler as IPilot6CreateHandler;
use App\Filament\Admin\Resources\IPilot6Resource\Api\Handlers\DeleteHandler as IPilot6DeleteHandler;
use App\Filament\Admin\Resources\IPilot6Resource\Api\Handlers\DetailHandler as IPilot6DetailHandler;
use App\Filament\Admin\Resources\IPilot6Resource\Api\Handlers\PaginationHandler as IPilot6PaginationHandler;
use App\Filament\Admin\Resources\IPilot6Resource\Api\Handlers\UpdateHandler as IPilot6UpdateHandler;
// JTC Blender 2
use App\Filament\Admin\Resources\IPilot7Resource\Api\Handlers\CreateHandler as IPilot7CreateHandler;
use App\Filament\Admin\Resources\IPilot7Resource\Api\Handlers\DeleteHandler as IPilot7DeleteHandler;
use App\Filament\Admin\Resources\IPilot7Resource\Api\Handlers\DetailHandler as IPilot7DetailHandler;
use App\Filament\Admin\Resources\IPilot7Resource\Api\Handlers\PaginationHandler as IPilot7PaginationHandler;
use App\Filament\Admin\Resources\IPilot7Resource\Api\Handlers\UpdateHandler as IPilot7UpdateHandler;
// JTC Blender 3
use App\Filament\Admin\Resources\IPilotResource\Api\Handlers\CreateHandler as IPilotCreateHandler;
use App\Filament\Admin\Resources\IPilotResource\Api\Handlers\DeleteHandler as IPilotDeleteHandler;
use App\Filament\Admin\Resources\IPilotResource\Api\Handlers\DetailHandler as IPilotDetailHandler;
use App\Filament\Admin\Resources\IPilotResource\Api\Handlers\PaginationHandler as IPilotPaginationHandler;
use App\Filament\Admin\Resources\IPilotResource\Api\Handlers\UpdateHandler as IPilotUpdateHandler;
// I Pilot 1
use App\Filament\Admin\Resources\JTCBlender2Resource\Api\Handlers\CreateHandler as JTCBlender2CreateHandler;
use App\Filament\Admin\Resources\JTCBlender2Resource\Api\Handlers\DeleteHandler as JTCBlender2DeleteHandler;
use App\Filament\Admin\Resources\JTCBlender2Resource\Api\Handlers\DetailHandler as JTCBlender2DetailHandler;
use App\Filament\Admin\Resources\JTCBlender2Resource\Api\Handlers\PaginationHandler as JTCBlender2PaginationHandler;
use App\Filament\Admin\Resources\JTCBlender2Resource\Api\Handlers\UpdateHandler as JTCBlender2UpdateHandler;
// I Pilot 2
use App\Filament\Admin\Resources\JTCBlender3Resource\Api\Handlers\CreateHandler as JTCBlender3CreateHandler;
use App\Filament\Admin\Resources\JTCBlender3Resource\Api\Handlers\DeleteHandler as JTCBlender3DeleteHandler;
use App\Filament\Admin\Resources\JTCBlender3Resource\Api\Handlers\DetailHandler as JTCBlender3DetailHandler;
use App\Filament\Admin\Resources\JTCBlender3Resource\Api\Handlers\PaginationHandler as JTCBlender3PaginationHandler;
use App\Filament\Admin\Resources\JTCBlender3Resource\Api\Handlers\UpdateHandler as JTCBlender3UpdateHandler;
// I Pilot 1
use App\Filament\Admin\Resources\JTCBlenderResource\Api\Handlers\CreateHandler as JTCBlenderCreateHandler;
use App\Filament\Admin\Resources\JTCBlenderResource\Api\Handlers\DeleteHandler as JTCBlenderDeleteHandler;
use App\Filament\Admin\Resources\JTCBlenderResource\Api\Handlers\DetailHandler as JTCBlenderDetailHandler;
use App\Filament\Admin\Resources\JTCBlenderResource\Api\Handlers\PaginationHandler as JTCBlenderPaginationHandler;
use App\Filament\Admin\Resources\JTCBlenderResource\Api\Handlers\UpdateHandler as JTCBlenderUpdateHandler;
// I Pilot 1
use App\Filament\Admin\Resources\Lavazza2Resource\Api\Handlers\CreateHandler as Lavazza2CreateHandler;
use App\Filament\Admin\Resources\Lavazza2Resource\Api\Handlers\DeleteHandler as Lavazza2DeleteHandler;
use App\Filament\Admin\Resources\Lavazza2Resource\Api\Handlers\DetailHandler as Lavazza2DetailHandler;
use App\Filament\Admin\Resources\Lavazza2Resource\Api\Handlers\PaginationHandler as Lavazza2PaginationHandler;
use App\Filament\Admin\Resources\Lavazza2Resource\Api\Handlers\UpdateHandler as Lavazza2UpdateHandler;
// I Pilot 1
use App\Filament\Admin\Resources\Lavazza3Resource\Api\Handlers\CreateHandler as Lavazza3CreateHandler;
use App\Filament\Admin\Resources\Lavazza3Resource\Api\Handlers\DeleteHandler as Lavazza3DeleteHandler;
use App\Filament\Admin\Resources\Lavazza3Resource\Api\Handlers\DetailHandler as Lavazza3DetailHandler;
use App\Filament\Admin\Resources\Lavazza3Resource\Api\Handlers\PaginationHandler as Lavazza3PaginationHandler;
use App\Filament\Admin\Resources\Lavazza3Resource\Api\Handlers\UpdateHandler as Lavazza3UpdateHandler;
// I Pilot 1
use App\Filament\Admin\Resources\LavazzaResource\Api\Handlers\CreateHandler as LavazzaCreateHandler;
use App\Filament\Admin\Resources\LavazzaResource\Api\Handlers\DeleteHandler as LavazzaDeleteHandler;
use App\Filament\Admin\Resources\LavazzaResource\Api\Handlers\DetailHandler as LavazzaDetailHandler;
use App\Filament\Admin\Resources\LavazzaResource\Api\Handlers\PaginationHandler as LavazzaPaginationHandler;
use App\Filament\Admin\Resources\LavazzaResource\Api\Handlers\UpdateHandler as LavazzaUpdateHandler;
// I Pilot 1
use App\Filament\Admin\Resources\LinkYTResource\Api\Handlers\CreateHandler as LinkYTCreateHandler;
use App\Filament\Admin\Resources\LinkYTResource\Api\Handlers\DeleteHandler as LinkYTDeleteHandler;
use App\Filament\Admin\Resources\LinkYTResource\Api\Handlers\DetailHandler as LinkYTDetailHandler;
use App\Filament\Admin\Resources\LinkYTResource\Api\Handlers\PaginationHandler as LinkYTPaginationHandler;
use App\Filament\Admin\Resources\LinkYTResource\Api\Handlers\UpdateHandler as LinkYTUpdateHandler;
// Annual Report
use App\Filament\Admin\Resources\MilklabResource\Api\Handlers\CreateHandler as MilklabCreateHandler;
use App\Filament\Admin\Resources\MilklabResource\Api\Handlers\DeleteHandler as MilklabDeleteHandler;
use App\Filament\Admin\Resources\MilklabResource\Api\Handlers\DetailHandler as MilklabDetailHandler;
use App\Filament\Admin\Resources\MilklabResource\Api\Handlers\PaginationHandler as MilklabPaginationHandler;
use App\Filament\Admin\Resources\MilklabResource\Api\Handlers\UpdateHandler as MilklabUpdateHandler;
// Companys Prospectus
use App\Filament\Admin\Resources\NoncreamerResource\Api\Handlers\CreateHandler as NoncreamerCreateHandler;
use App\Filament\Admin\Resources\NoncreamerResource\Api\Handlers\DeleteHandler as NoncreamerDeleteHandler;
use App\Filament\Admin\Resources\NoncreamerResource\Api\Handlers\DetailHandler as NoncreamerDetailHandler;
use App\Filament\Admin\Resources\NoncreamerResource\Api\Handlers\PaginationHandler as NoncreamerPaginationHandler;
use App\Filament\Admin\Resources\NoncreamerResource\Api\Handlers\UpdateHandler as NoncreamerUpdateHandler;
// Financial Report
use App\Filament\Admin\Resources\PressReleaseResource\Api\Handlers\CreateHandler as PressReleaseCreateHandler;
use App\Filament\Admin\Resources\PressReleaseResource\Api\Handlers\DeleteHandler as PressReleaseDeleteHandler;
use App\Filament\Admin\Resources\PressReleaseResource\Api\Handlers\DetailHandler as PressReleaseDetailHandler;
use App\Filament\Admin\Resources\PressReleaseResource\Api\Handlers\PaginationHandler as PressReleasePaginationHandler;
use App\Filament\Admin\Resources\PressReleaseResource\Api\Handlers\UpdateHandler as PressReleaseUpdateHandler;
// Companys Discloure
use App\Filament\Admin\Resources\SauceResource\Api\Handlers\CreateHandler as SauceCreateHandler;
use App\Filament\Admin\Resources\SauceResource\Api\Handlers\DeleteHandler as SauceDeleteHandler;
use App\Filament\Admin\Resources\SauceResource\Api\Handlers\DetailHandler as SauceDetailHandler;
use App\Filament\Admin\Resources\SauceResource\Api\Handlers\PaginationHandler as SaucePaginationHandler;
use App\Filament\Admin\Resources\SauceResource\Api\Handlers\UpdateHandler as SauceUpdateHandler;
// Press Release
use App\Filament\Admin\Resources\SliderIndexResource\Api\Handlers\CreateHandler as SliderIndexCreateHandler;
use App\Filament\Admin\Resources\SliderIndexResource\Api\Handlers\DeleteHandler as SliderIndexDeleteHandler;
use App\Filament\Admin\Resources\SliderIndexResource\Api\Handlers\DetailHandler as SliderIndexDetailHandler;
use App\Filament\Admin\Resources\SliderIndexResource\Api\Handlers\PaginationHandler as SliderIndexPaginationHandler;
use App\Filament\Admin\Resources\SliderIndexResource\Api\Handlers\UpdateHandler as SliderIndexUpdateHandler;
// General Meeting
use App\Filament\Admin\Resources\SyrupResource\Api\Handlers\CreateHandler as SyrupCreateHandler;
use App\Filament\Admin\Resources\SyrupResource\Api\Handlers\DeleteHandler as SyrupDeleteHandler;
use App\Filament\Admin\Resources\SyrupResource\Api\Handlers\DetailHandler as SyrupDetailHandler;
use App\Filament\Admin\Resources\SyrupResource\Api\Handlers\PaginationHandler as SyrupPaginationHandler;
use App\Filament\Admin\Resources\SyrupResource\Api\Handlers\UpdateHandler as SyrupUpdateHandler;
// CSR Information
use App\Filament\Admin\Resources\VideoLocalIndexResource\Api\Handlers\CreateHandler as VideoLocalIndexCreateHandler;
use App\Filament\Admin\Resources\VideoLocalIndexResource\Api\Handlers\DeleteHandler as VideoLocalIndexDeleteHandler;
use App\Filament\Admin\Resources\VideoLocalIndexResource\Api\Handlers\DetailHandler as VideoLocalIndexDetailHandler;
use App\Filament\Admin\Resources\VideoLocalIndexResource\Api\Handlers\PaginationHandler as VideoLocalIndexPaginationHandler;
use App\Filament\Admin\Resources\VideoLocalIndexResource\Api\Handlers\UpdateHandler as VideoLocalIndexUpdateHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    // Protected route
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::prefix('slider_indices')->group(function () {
        Route::post('/', [SliderIndexCreateHandler::class, 'handler'])->name('api.slider_indices.create');
        Route::get('/', [SliderIndexPaginationHandler::class, 'handler'])->name('api.slider_indices.pagination');
        Route::get('/{id}', [SliderIndexDetailHandler::class, 'handler'])->name('api.slider_indices.detail');
        Route::put('/{id}', [SliderIndexUpdateHandler::class, 'handler'])->name('api.slider_indices.update');
        Route::delete('/{id}', [SliderIndexDeleteHandler::class, 'handler'])->name('api.slider_indices.delete');
    });

    Route::prefix('video_local_indices')->group(function () {
        Route::post('/', [VideoLocalIndexCreateHandler::class, 'handler'])->name('api.video_local_indices.create');
        Route::get('/', [VideoLocalIndexPaginationHandler::class, 'handler'])->name('api.video_local_indices.pagination');
        Route::get('/{id}', [VideoLocalIndexDetailHandler::class, 'handler'])->name('api.video_local_indices.detail');
        Route::put('/{id}', [VideoLocalIndexUpdateHandler::class, 'handler'])->name('api.video_local_indices.update');
        Route::delete('/{id}', [VideoLocalIndexDeleteHandler::class, 'handler'])->name('api.video_local_indices.delete');
    });

    Route::prefix('syrups')->group(function () {
        Route::post('/', [SyrupCreateHandler::class, 'handler'])->name('api.syrups.create');
        Route::get('/', [SyrupPaginationHandler::class, 'handler'])->name('api.syrups.pagination');
        Route::get('/{id}', [SyrupDetailHandler::class, 'handler'])->name('api.syrups.detail');
        Route::put('/{id}', [SyrupUpdateHandler::class, 'handler'])->name('api.syrups.update');
        Route::delete('/{id}', [SyrupDeleteHandler::class, 'handler'])->name('api.syrups.delete');
    });

    Route::prefix('sauces')->group(function () {
        Route::post('/', [SauceCreateHandler::class, 'handler'])->name('api.sauces.create');
        Route::get('/', [SaucePaginationHandler::class, 'handler'])->name('api.sauces.pagination');
        Route::get('/{id}', [SauceDetailHandler::class, 'handler'])->name('api.sauces.detail');
        Route::put('/{id}', [SauceUpdateHandler::class, 'handler'])->name('api.sauces.update');
        Route::delete('/{id}', [SauceDeleteHandler::class, 'handler'])->name('api.sauces.delete');
    });

    Route::prefix('frappes')->group(function () {
        Route::post('/', [FrappeCreateHandler::class, 'handler'])->name('api.frappes.create');
        Route::get('/', [FrappePaginationHandler::class, 'handler'])->name('api.frappes.pagination');
        Route::get('/{id}', [FrappeDetailHandler::class, 'handler'])->name('api.frappes.detail');
        Route::put('/{id}', [FrappeUpdateHandler::class, 'handler'])->name('api.frappes.update');
        Route::delete('/{id}', [FrappeDeleteHandler::class, 'handler'])->name('api.frappes.delete');
    });

    Route::prefix('fruitmixes')->group(function () {
        Route::post('/', [FruitmixCreateHandler::class, 'handler'])->name('api.fruitmixes.create');
        Route::get('/', [FruitmixPaginationHandler::class, 'handler'])->name('api.fruitmixes.pagination');
        Route::get('/{id}', [FruitmixDetailHandler::class, 'handler'])->name('api.fruitmixes.detail');
        Route::put('/{id}', [FruitmixUpdateHandler::class, 'handler'])->name('api.fruitmixes.update');
        Route::delete('/{id}', [FruitmixDeleteHandler::class, 'handler'])->name('api.fruitmixes.delete');
    });

    Route::prefix('lavazzas')->group(function () {
        Route::post('/', [LavazzaCreateHandler::class, 'handler'])->name('api.lavazzas.create');
        Route::get('/', [LavazzaPaginationHandler::class, 'handler'])->name('api.lavazzas.pagination');
        Route::get('/{id}', [LavazzaDetailHandler::class, 'handler'])->name('api.lavazzas.detail');
        Route::put('/{id}', [LavazzaUpdateHandler::class, 'handler'])->name('api.lavazzas.update');
        Route::delete('/{id}', [LavazzaDeleteHandler::class, 'handler'])->name('api.lavazzas.delete');
    });

    Route::prefix('lavazza2s')->group(function () {
        Route::post('/', [Lavazza2CreateHandler::class, 'handler'])->name('api.lavazza2s.create');
        Route::get('/', [Lavazza2PaginationHandler::class, 'handler'])->name('api.lavazza2s.pagination');
        Route::get('/{id}', [Lavazza2DetailHandler::class, 'handler'])->name('api.lavazza2s.detail');
        Route::put('/{id}', [Lavazza2UpdateHandler::class, 'handler'])->name('api.lavazza2s.update');
        Route::delete('/{id}', [Lavazza2DeleteHandler::class, 'handler'])->name('api.lavazza2s.delete');
    });

    Route::prefix('lavazza3s')->group(function () {
        Route::post('/', [Lavazza3CreateHandler::class, 'handler'])->name('api.lavazza3s.create');
        Route::get('/', [Lavazza3PaginationHandler::class, 'handler'])->name('api.lavazza3s.pagination');
        Route::get('/{id}', [Lavazza3DetailHandler::class, 'handler'])->name('api.lavazza3s.detail');
        Route::put('/{id}', [Lavazza3UpdateHandler::class, 'handler'])->name('api.lavazza3s.update');
        Route::delete('/{id}', [Lavazza3DeleteHandler::class, 'handler'])->name('api.lavazza3s.delete');
    });

    Route::prefix('milklabs')->group(function () {
        Route::post('/', [MilklabCreateHandler::class, 'handler'])->name('api.milklabs.create');
        Route::get('/', [MilklabPaginationHandler::class, 'handler'])->name('api.milklabs.pagination');
        Route::get('/{id}', [MilklabDetailHandler::class, 'handler'])->name('api.milklabs.detail');
        Route::put('/{id}', [MilklabUpdateHandler::class, 'handler'])->name('api.milklabs.update');
        Route::delete('/{id}', [MilklabDeleteHandler::class, 'handler'])->name('api.milklabs.delete');
    });

    Route::prefix('creamers')->group(function () {
        Route::post('/', [CreamerCreateHandler::class, 'handler'])->name('api.creamers.create');
        Route::get('/', [CreamerPaginationHandler::class, 'handler'])->name('api.creamers.pagination');
        Route::get('/{id}', [CreamerDetailHandler::class, 'handler'])->name('api.creamers.detail');
        Route::put('/{id}', [CreamerUpdateHandler::class, 'handler'])->name('api.creamers.update');
        Route::delete('/{id}', [CreamerDeleteHandler::class, 'handler'])->name('api.creamers.delete');
    });

    Route::prefix('non_creamers')->group(function () {
        Route::post('/', [NoncreamerCreateHandler::class, 'handler'])->name('api.non_creamers.create');
        Route::get('/', [NoncreamerPaginationHandler::class, 'handler'])->name('api.non_creamers.pagination');
        Route::get('/{id}', [NoncreamerDetailHandler::class, 'handler'])->name('api.non_creamers.detail');
        Route::put('/{id}', [NoncreamerUpdateHandler::class, 'handler'])->name('api.non_creamers.update');
        Route::delete('/{id}', [NoncreamerDeleteHandler::class, 'handler'])->name('api.non_creamers.delete');
    });

    Route::prefix('link_y_t_s')->group(function () {
        Route::post('/', [LinkYTCreateHandler::class, 'handler'])->name('api.link_y_t_s.create');
        Route::get('/', [LinkYTPaginationHandler::class, 'handler'])->name('api.link_y_t_s.pagination');
        Route::get('/{id}', [LinkYTDetailHandler::class, 'handler'])->name('api.link_y_t_s.detail');
        Route::put('/{id}', [LinkYTUpdateHandler::class, 'handler'])->name('api.link_y_t_s.update');
        Route::delete('/{id}', [LinkYTDeleteHandler::class, 'handler'])->name('api.link_y_t_s.delete');
    });

    Route::prefix('j_t_c_blenders')->group(function () {
        Route::post('/', [JTCBlenderCreateHandler::class, 'handler'])->name('api.j_t_c_blenders.create');
        Route::get('/', [JTCBlenderPaginationHandler::class, 'handler'])->name('api.j_t_c_blenders.pagination');
        Route::get('/{id}', [JTCBlenderDetailHandler::class, 'handler'])->name('api.j_t_c_blenders.detail');
        Route::put('/{id}', [JTCBlenderUpdateHandler::class, 'handler'])->name('api.j_t_c_blenders.update');
        Route::delete('/{id}', [JTCBlenderDeleteHandler::class, 'handler'])->name('api.j_t_c_blenders.delete');
    });

    Route::prefix('j_t_c_blender2s')->group(function () {
        Route::post('/', [JTCBlender2CreateHandler::class, 'handler'])->name('api.j_t_c_blender2s.create');
        Route::get('/', [JTCBlender2PaginationHandler::class, 'handler'])->name('api.j_t_c_blender2s.pagination');
        Route::get('/{id}', [JTCBlender2DetailHandler::class, 'handler'])->name('api.j_t_c_blender2s.detail');
        Route::put('/{id}', [JTCBlender2UpdateHandler::class, 'handler'])->name('api.j_t_c_blender2s.update');
        Route::delete('/{id}', [JTCBlender2DeleteHandler::class, 'handler'])->name('api.j_t_c_blender2s.delete');
    });

    Route::prefix('j_t_c_blender3s')->group(function () {
        Route::post('/', [JTCBlender3CreateHandler::class, 'handler'])->name('api.j_t_c_blender3s.create');
        Route::get('/', [JTCBlender3PaginationHandler::class, 'handler'])->name('api.j_t_c_blender3s.pagination');
        Route::get('/{id}', [JTCBlender3DetailHandler::class, 'handler'])->name('api.j_t_c_blender3s.detail');
        Route::put('/{id}', [JTCBlender3UpdateHandler::class, 'handler'])->name('api.j_t_c_blender3s.update');
        Route::delete('/{id}', [JTCBlender3DeleteHandler::class, 'handler'])->name('api.j_t_c_blender3s.delete');
    });

    Route::prefix('i_pilots')->group(function () {
        Route::post('/', [IPilotCreateHandler::class, 'handler'])->name('api.i_pilots.create');
        Route::get('/', [IPilotPaginationHandler::class, 'handler'])->name('api.i_pilots.pagination');
        Route::get('/{id}', [IPilotDetailHandler::class, 'handler'])->name('api.i_pilots.detail');
        Route::put('/{id}', [IPilotUpdateHandler::class, 'handler'])->name('api.i_pilots.update');
        Route::delete('/{id}', [IPilotDeleteHandler::class, 'handler'])->name('api.i_pilots.delete');
    });

    Route::prefix('i_pilot2s')->group(function () {
        Route::post('/', [IPilot2CreateHandler::class, 'handler'])->name('api.i_pilot2s.create');
        Route::get('/', [IPilot2PaginationHandler::class, 'handler'])->name('api.i_pilot2s.pagination');
        Route::get('/{id}', [IPilot2DetailHandler::class, 'handler'])->name('api.i_pilot2s.detail');
        Route::put('/{id}', [IPilot2UpdateHandler::class, 'handler'])->name('api.i_pilot2s.update');
        Route::delete('/{id}', [IPilot2DeleteHandler::class, 'handler'])->name('api.i_pilot2s.delete');
    });

    Route::prefix('i_pilot3s')->group(function () {
        Route::post('/', [IPilot3CreateHandler::class, 'handler'])->name('api.i_pilot3s.create');
        Route::get('/', [IPilot3PaginationHandler::class, 'handler'])->name('api.i_pilot3s.pagination');
        Route::get('/{id}', [IPilot3DetailHandler::class, 'handler'])->name('api.i_pilot3s.detail');
        Route::put('/{id}', [IPilot3UpdateHandler::class, 'handler'])->name('api.i_pilot3s.update');
        Route::delete('/{id}', [IPilot3DeleteHandler::class, 'handler'])->name('api.i_pilot3s.delete');
    });

    Route::prefix('i_pilot4s')->group(function () {
        Route::post('/', [IPilot4CreateHandler::class, 'handler'])->name('api.i_pilot4s.create');
        Route::get('/', [IPilot4PaginationHandler::class, 'handler'])->name('api.i_pilot4s.pagination');
        Route::get('/{id}', [IPilot4DetailHandler::class, 'handler'])->name('api.i_pilot4s.detail');
        Route::put('/{id}', [IPilot4UpdateHandler::class, 'handler'])->name('api.i_pilot4s.update');
        Route::delete('/{id}', [IPilot4DeleteHandler::class, 'handler'])->name('api.i_pilot4s.delete');
    });

    Route::prefix('i_pilot5s')->group(function () {
        Route::post('/', [IPilot5CreateHandler::class, 'handler'])->name('api.i_pilot5s.create');
        Route::get('/', [IPilot5PaginationHandler::class, 'handler'])->name('api.i_pilot5s.pagination');
        Route::get('/{id}', [IPilot5DetailHandler::class, 'handler'])->name('api.i_pilot5s.detail');
        Route::put('/{id}', [IPilot5UpdateHandler::class, 'handler'])->name('api.i_pilot5s.update');
        Route::delete('/{id}', [IPilot5DeleteHandler::class, 'handler'])->name('api.i_pilot5s.delete');
    });

    Route::prefix('i_pilot6s')->group(function () {
        Route::post('/', [IPilot6CreateHandler::class, 'handler'])->name('api.i_pilot6s.create');
        Route::get('/', [IPilot6PaginationHandler::class, 'handler'])->name('api.i_pilot6s.pagination');
        Route::get('/{id}', [IPilot6DetailHandler::class, 'handler'])->name('api.i_pilot6s.detail');
        Route::put('/{id}', [IPilot6UpdateHandler::class, 'handler'])->name('api.i_pilot6s.update');
        Route::delete('/{id}', [IPilot6DeleteHandler::class, 'handler'])->name('api.i_pilot6s.delete');
    });

    Route::prefix('i_pilot7s')->group(function () {
        Route::post('/', [IPilot7CreateHandler::class, 'handler'])->name('api.i_pilot7s.create');
        Route::get('/', [IPilot7PaginationHandler::class, 'handler'])->name('api.i_pilot7s.pagination');
        Route::get('/{id}', [IPilot7DetailHandler::class, 'handler'])->name('api.i_pilot7s.detail');
        Route::put('/{id}', [IPilot7UpdateHandler::class, 'handler'])->name('api.i_pilot7s.update');
        Route::delete('/{id}', [IPilot7DeleteHandler::class, 'handler'])->name('api.i_pilot7s.delete');
    });

    Route::prefix('annual_reports')->group(function () {
        Route::post('/', [AnnualReportCreateHandler::class, 'handler'])->name('api.annual_reports.create');
        Route::get('/', [AnnualReportPaginationHandler::class, 'handler'])->name('api.annual_reports.pagination');
        Route::get('/{id}', [AnnualReportDetailHandler::class, 'handler'])->name('api.annual_reports.detail');
        Route::put('/{id}', [AnnualReportUpdateHandler::class, 'handler'])->name('api.annual_reports.update');
        Route::delete('/{id}', [AnnualReportDeleteHandler::class, 'handler'])->name('api.annual_reports.delete');
    });

    Route::prefix('companys_prospectuses')->group(function () {
        Route::post('/', [CompanysProspectusCreateHandler::class, 'handler'])->name('api.companys_prospectuses.create');
        Route::get('/', [CompanysProspectusPaginationHandler::class, 'handler'])->name('api.companys_prospectuses.pagination');
        Route::get('/{id}', [CompanysProspectusDetailHandler::class, 'handler'])->name('api.companys_prospectuses.detail');
        Route::put('/{id}', [CompanysProspectusUpdateHandler::class, 'handler'])->name('api.companys_prospectuses.update');
        Route::delete('/{id}', [CompanysProspectusDeleteHandler::class, 'handler'])->name('api.companys_prospectuses.delete');
    });

    Route::prefix('financial_reports')->group(function () {
        Route::post('/', [FinancialReportCreateHandler::class, 'handler'])->name('api.financial_reports.create');
        Route::get('/', [FinancialReportPaginationHandler::class, 'handler'])->name('api.financial_reports.pagination');
        Route::get('/{id}', [FinancialReportDetailHandler::class, 'handler'])->name('api.financial_reports.detail');
        Route::put('/{id}', [FinancialReportUpdateHandler::class, 'handler'])->name('api.financial_reports.update');
        Route::delete('/{id}', [FinancialReportDeleteHandler::class, 'handler'])->name('api.financial_reports.delete');
    });

    Route::prefix('companys_disclosures')->group(function () {
        Route::post('/', [CompanysDisclosureCreateHandler::class, 'handler'])->name('api.companys_disclosures.create');
        Route::get('/', [CompanysDisclosurePaginationHandler::class, 'handler'])->name('api.companys_disclosures.pagination');
        Route::get('/{id}', [CompanysDisclosureDetailHandler::class, 'handler'])->name('api.companys_disclosures.detail');
        Route::put('/{id}', [CompanysDisclosureUpdateHandler::class, 'handler'])->name('api.companys_disclosures.update');
        Route::delete('/{id}', [CompanysDisclosureDeleteHandler::class, 'handler'])->name('api.companys_disclosures.delete');
    });

    Route::prefix('press_releases')->group(function () {
        Route::post('/', [PressReleaseCreateHandler::class, 'handler'])->name('api.press_releases.create');
        Route::get('/', [PressReleasePaginationHandler::class, 'handler'])->name('api.press_releases.pagination');
        Route::get('/{id}', [PressReleaseDetailHandler::class, 'handler'])->name('api.press_releases.detail');
        Route::put('/{id}', [PressReleaseUpdateHandler::class, 'handler'])->name('api.press_releases.update');
        Route::delete('/{id}', [PressReleaseDeleteHandler::class, 'handler'])->name('api.press_releases.delete');
    });

    Route::prefix('general_meetings')->group(function () {
        Route::post('/', [GeneralMeetingCreateHandler::class, 'handler'])->name('api.general_meetings.create');
        Route::get('/', [GeneralMeetingPaginationHandler::class, 'handler'])->name('api.general_meetings.pagination');
        Route::get('/{id}', [GeneralMeetingDetailHandler::class, 'handler'])->name('api.general_meetings.detail');
        Route::put('/{id}', [GeneralMeetingUpdateHandler::class, 'handler'])->name('api.general_meetings.update');
        Route::delete('/{id}', [GeneralMeetingDeleteHandler::class, 'handler'])->name('api.general_meetings.delete');
    });

    Route::prefix('c_s_r_information')->group(function () {
        Route::post('/', [CSRInformationCreateHandler::class, 'handler'])->name('api.c_s_r_information.create');
        Route::get('/', [CSRInformationPaginationHandler::class, 'handler'])->name('api.c_s_r_information.pagination');
        Route::get('/{id}', [CSRInformationDetailHandler::class, 'handler'])->name('api.c_s_r_information.detail');
        Route::put('/{id}', [CSRInformationUpdateHandler::class, 'handler'])->name('api.c_s_r_information.update');
        Route::delete('/{id}', [CSRInformationDeleteHandler::class, 'handler'])->name('api.c_s_r_information.delete');
    });
});
