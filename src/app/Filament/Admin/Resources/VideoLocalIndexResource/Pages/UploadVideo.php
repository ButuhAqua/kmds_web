<?php

namespace App\Filament\Admin\Resources\VideoLocalIndexResource\Pages;

use App\Filament\Admin\Resources\VideoLocalIndexResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\Page;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\VideoLocalIndex;

class UploadVideo extends Page
{
    use WithFileUploads;

    protected static string $resource = VideoLocalIndexResource::class;
    protected static string $view = 'filament.admin.resources.video-local-index-resource.pages.upload-video';

    public $videoTitle;  // ubah nama properti supaya gak konflik
    public $video;

    public function upload()
    {
        $this->validate([
            'videoTitle' => 'required|string|max:255',
            'video' => 'required|file|mimes:mp4,mov,avi|max:102400',
        ]);

        $videoPath = $this->video->store('videos', 'public');

        VideoLocalIndex::create([
            'title' => $this->videoTitle,
            'video' => $videoPath,
        ]);

        session()->flash('success', 'Video uploaded successfully!');
        $this->reset(['videoTitle', 'video']);
    }

    protected function getActions(): array
    {
        return [
            Actions\Action::make('back')->url(VideoLocalIndexResource::getUrl()),
        ];
    }
}
