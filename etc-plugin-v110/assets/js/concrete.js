(function($){
  function calc($form){
    const L = ETC.num($form.find('[name="length"]').val());
    const W = ETC.num($form.find('[name="width"]').val());
    const D_in = ETC.num($form.find('[name="depth"]').val());
    const waste = ETC.num($form.find('[name="waste"]').val())/100;
    const rebar = $form.find('[name="rebar"]').val();
    const spacing = ETC.num($form.find('[name="spacing"]').val());

    const depth_ft = D_in / 12.0;
    const ft3 = L * W * depth_ft;
    const yd3 = ft3 / 27.0;
    const yd3_waste = yd3 * (1 + waste);

    const L_in = L * 12.0, W_in = W * 12.0;
    const bars_len_count = spacing > 0 ? Math.ceil(W_in / spacing) : 0;
    const bars_wid_count = spacing > 0 ? Math.ceil(L_in / spacing) : 0;
    const total_len_ft = (bars_len_count * L) + (bars_wid_count * W);

    const weightPerFt = (rebar === '#4') ? 0.668 : 0.376;
    const total_weight_lb = total_len_ft * weightPerFt;

    $form.find('.etc-result').html(
      `<div class="etc-card">
        <div class="etc-grid">
          <div><strong>Volume (ft³):</strong> ${ETC.round(ft3)}</div>
          <div><strong>Cubic Yards:</strong> ${ETC.round(yd3)}</div>
          <div><strong>With Waste:</strong> ${ETC.round(yd3_waste)} yd³</div>
          <div class="etc-small">Note: 1 yd³ = 27 ft³.</div>
        </div>
        <hr style="margin:.75rem 0;border:none;border-top:1px solid #e5e7eb" />
        <div class="etc-grid">
          <div><strong>Rebar size:</strong> ${rebar}</div>
          <div><strong>Grid spacing:</strong> ${spacing}"</div>
          <div><strong>Total Rebar Length:</strong> ${ETC.round(total_len_ft)} ft</div>
          <div><strong>Approx. Rebar Weight:</strong> ${ETC.round(total_weight_lb)} lb</div>
        </div>
        <div class="etc-small" style="margin-top:.5rem">Rebar figures are estimates for material planning only and do not replace structural design.</div>
      </div>`
    );
  }

  $(function(){
    $(document).on('click', '.etc-concrete .etc-calc', function(){
      calc($(this).closest('form'));
    });
  });
})(jQuery);
