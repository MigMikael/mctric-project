@extends('app')

@section('title', __('messages.home.webTitle'))

@section('content')
    <header class="sub-title">
        <div class="sub-title-overlay"></div>
        <div class="container h-100">
            <div class="d-flex h-100 text-center align-items-center">
                <div class="w-100 text-white" style="z-index: 3">
                    <h1 class="text-ellipsis text-center">
                        {{ __('messages.app.aboutMenu') }}
                    </h1>
                </div>
            </div>
        </div>
    </header>
    <section class="bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 v-center">
                    <div class="form-group">
                        <h2 class="bottom15">{{ __('messages.home.aboutHeading') }}</h2>
                        <p>{{ __('messages.home.aboutParagraphOne') }}</p>
                        <p>{{ __('messages.home.aboutParagraphTwo') }}</p>
                        <p>{{ __('messages.home.aboutParagraphThree') }}</p>
                    </div>
                </div>
                <div class="col-lg-6 v-center">
                    <div class="iframe-container form-group">
                        <iframe src="https://www.youtube-nocookie.com/embed/NlIv4u7dtQU" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 form-group">
                    <div class="vision-wrapper">
                        <h2 class="mb-4">{{ __('messages.home.philosophyHeading') }}</h2>
                        <p>{{ __('messages.home.philosophyParagraphOne') }}</p>
                    </div>
                </div>
                <div class="col-md-4 form-group">
                    <div class="vision-wrapper">
                        <h2 class="mb-4">{{ __('messages.home.missionHeading') }}</h2>
                        <p>{{ __('messages.home.missionOne') }} <br>
                            {{ __('messages.home.missionTwo') }} <br>
                            <!--{{ __('messages.home.missionThree') }}-->
                        </p>
                    </div>
                </div>
                <div class="col-md-4 form-group">
                    <div class="vision-wrapper">
                        <h2 class="mb-4">{{ __('messages.home.policyHeading') }}</h2>
                        <p>{{ __('messages.home.policyDescription') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-12">
                    <h2 class="mb-4">{{ __('messages.home.objectiveHeading') }}</h2>
                    <p>
                        {{ __('messages.home.objectiveOne') }}<br>
                        {{ __('messages.home.objectiveTwo') }}<br>
                        {{ __('messages.home.objectiveThree') }}<br>
                        {{ __('messages.home.objectiveFour') }}<br>
                        {{ __('messages.home.objectiveFive') }}<br>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-light py-5" aria-labelledby="board-director-heading">
        <div class="container">
            <h2 id="board-director-heading" class="text-center section-title mb-4">
                {{ __('messages.home.boardDirectorHeading') }}
            </h2>
            <div class="row justify-content-center">
                @foreach ($boardDirectors as $boardDirector)
                    @php
                        $useBoardDirectorThai =
                            app()->getLocale() === 'th' &&
                            filled($boardDirector->first_name_th) &&
                            filled($boardDirector->last_name_th) &&
                            filled($boardDirector->job_title_th);

                        $boardDirectorFirstName = $useBoardDirectorThai
                            ? $boardDirector->first_name_th
                            : $boardDirector->first_name;
                        $boardDirectorLastName = $useBoardDirectorThai ? $boardDirector->last_name_th : $boardDirector->last_name;
                        $boardDirectorJobTitle = $useBoardDirectorThai ? $boardDirector->job_title_th : $boardDirector->job_title;
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="text-center mb-3">
                            @if ($boardDirector->image_id)
                                <img class="img-fluid rounded mb-3" src="{{ url('image/show/' . $boardDirector->image_id) }}"
                                    alt="{{ $boardDirectorFirstName }} {{ $boardDirectorLastName }}" width="600"
                                    height="600" loading="lazy" style="width: 100%; max-width: 240px; height: auto;">
                            @endif
                            <h5 class="mb-1">
                                {{ $boardDirectorFirstName }} {{ $boardDirectorLastName }}
                            </h5>
                            <p class="text-muted mb-0">{{ $boardDirectorJobTitle }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
        <section class="bg-white py-5" aria-labelledby="executive-committee-heading">
        <div class="container">
            <h2 id="executive-committee-heading" class="text-center section-title mb-4">
                {{ __('messages.home.executiveCommitteeHeading') }}
            </h2>
            <div class="row justify-content-center">
                @foreach ($executiveCommittees as $executiveCommittee)
                    @php
                        $useexecutiveCommitteeThai =
                            app()->getLocale() === 'th' &&
                            filled($executiveCommittee->first_name_th) &&
                            filled($executiveCommittee->last_name_th) &&
                            filled($executiveCommittee->job_title_th);

                        $executiveCommitteeFirstName = $useexecutiveCommitteeThai
                            ? $executiveCommittee->first_name_th
                            : $executiveCommittee->first_name;
                        $executiveCommitteeLastName = $useexecutiveCommitteeThai ? $executiveCommittee->last_name_th : $executiveCommittee->last_name;
                        $executiveCommitteeJobTitle = $useexecutiveCommitteeThai ? $executiveCommittee->job_title_th : $executiveCommittee->job_title;
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="text-center mb-3">
                            @if ($executiveCommittee->image_id)
                                <img class="img-fluid rounded mb-3" src="{{ url('image/show/' . $executiveCommittee->image_id) }}"
                                    alt="{{ $executiveCommitteeFirstName }} {{ $executiveCommitteeLastName }}" width="600"
                                    height="600" loading="lazy" style="width: 100%; max-width: 240px; height: auto;">
                            @endif
                            <h5 class="mb-1">
                                {{ $executiveCommitteeFirstName }} {{ $executiveCommitteeLastName }}
                            </h5>
                            <p class="text-muted mb-0">{{ $executiveCommitteeJobTitle }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="bg-light py-5" aria-labelledby="management-heading">
        <div class="container">
            <h2 id="management-heading" class="text-center section-title mb-4">
                {{ __('messages.home.managementTeamHeading') }}
            </h2>
            <div class="row justify-content-center">
                @foreach ($managements as $management)
                    @php
                        $useManagementThai =
                            app()->getLocale() === 'th' &&
                            filled($management->first_name_th) &&
                            filled($management->last_name_th) &&
                            filled($management->job_title_th);

                        $managementFirstName = $useManagementThai
                            ? $management->first_name_th
                            : $management->first_name;
                        $managementLastName = $useManagementThai ? $management->last_name_th : $management->last_name;
                        $managementJobTitle = $useManagementThai ? $management->job_title_th : $management->job_title;
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="text-center mb-3">
                            @if ($management->image_id)
                                <img class="img-fluid rounded mb-3" src="{{ url('image/show/' . $management->image_id) }}"
                                    alt="{{ $managementFirstName }} {{ $managementLastName }}" width="600"
                                    height="600" loading="lazy" style="width: 100%; max-width: 240px; height: auto;">
                            @endif
                            <h5 class="mb-1">
                                {{ $managementFirstName }} {{ $managementLastName }}
                            </h5>
                            <p class="text-muted mb-0">{{ $managementJobTitle }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="bg-white">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-center section-title">{{ __('messages.home.clientHeading') }}</h2>
                </div>
            </div>
            <div class="client-wrapper">
                <div class="owl-general owl-carousel owl-theme">
                    @foreach ($clients as $client)
                        <div>
                            <img class="image-client" src="{{ url('image/show/' . $client->image_id) }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center align-items-center">
                        <button type="button" class="btn view-btn" onclick="location.href='{{ url('/clients') }}'"
                            style="margin-top: 30px;">
                            {{ __('messages.home.clientButton') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-center section-title">{{ __('messages.home.awardHeading') }}</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="award-wrapper text-center">
                        <div style="padding-bottom: 50px;">
                            <i class="fas fa-award fa-5x"></i>
                        </div>
                        <p>{{ __('messages.home.awardDescription') }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center align-items-center">
                        <button type="button" class="btn view-btn"
                            onclick="location.href='{{ url('/awards') }}'">{{ __('messages.home.awardButton') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--
        <section class="bg-white">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="text-center section-title">{{ __('messages.home.companyAnnouncementHeading') }}</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="award-wrapper text-center">
                            <div style="padding-bottom: 50px;">
                                <i class="fas fa-building fa-5x"></i>
                            </div>
                            <p>{{ __('messages.home.companyAnnouncementDescription') }}</p>
                        </div>
                    </div>
                </div>
                <div class="row document-wrapper">
                    <div class="col-md-12">
                        <div class="text-center">
                            <div class="mb-4">
                                <a class="btn btn-primary" href="#" download></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    -->
@endsection
