  <section class="feature-area pb-90px">
      <div class="container">
          <div class="row feature-content-wrap">

              @foreach ($all_Info as $item)
                  <div class="col-lg-4 responsive-column-half">
                      <div class="info-box">
                          <div class="info-overlay"></div>

                          <div class="icon-element mx-auto shadow-sm"
                              style="font-size: 2rem; width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                              {!! $item->icon !!}
                          </div>

                          <h3 class="info__title">{{ $item->title }}</h3>
                          <p class="info__text">
                              {{ $item->description }}
                          </p>
                      </div><!-- end info-box -->
                  </div><!-- end col-lg-3 -->
              @endforeach
          </div><!-- end row -->
      </div><!-- end container -->
  </section>
