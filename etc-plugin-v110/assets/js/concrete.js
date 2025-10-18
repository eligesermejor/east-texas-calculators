(function($){
  const PSI_RECO = {
    2500: "Interior slabs and non-structural uses in warm climates.",
    3000: "Sidewalks and patios in moderate climates; light-duty slabs.",
    3500: "Driveways and garage slabs with passenger vehicles.",
    4000: "Heavier-duty driveways, garage slabs, and colder climates.",
    4500: "Structural or cold-weather applications; heavier loads.",
    5000: "High-strength or engineered applications; consult a pro."
  };

  function calc($form){
    const L = ETC.num($form.find('[name="length"]').val());
    const W = ETC.num($form.find('[name="width"]').val());
    const D_in = ETC.num($form.find('[name="depth"]').val());

    const wasteConc = ETC.num($form.find('[name="waste"]').val())/100;
    const rebarWaste = ETC.num($form.find('[name="rebar_waste"]').val())/100;

    const rebar = $form.find('[name="rebar"]').val();
    const spacing = ETC.num($form.find('[name="spacing"]').val());
    const psi = ETC.num($form.find('[name="psi"]').val()) || 3000;

    const depth_ft = D_in / 12.0;
    const ft3 = L * W * depth_ft;
    const yd3 = ft3 / 27.0;
    const yd3_waste = yd3 * (1 + wasteConc);

    const L_in = L * 12.0, W_in = W * 12.0;
    const bars_len_count = spacing > 0 ? Math.floor(W_in / spacing) + 1 : 0;
    const bars_wid_count = spacing > 0 ? Math.floor(L_in / spacing) + 1 : 0;
    const total_len_ft_raw = (bars_len_count * L) + (bars_wid_count * W);
    const total_len_ft = total_len_ft_raw * (1 + rebarWaste);

    const weightPerFt = (rebar === '#4') ? 0.668 : 0.376;
    const total_weight_lb = total_len_ft * weightPerFt;

    const reco = PSI_RECO[psi] || PSI_RECO[3000];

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
          <div><strong>Rebar Waste:</strong> ${ETC.round(rebarWaste*100)}%</div>
          <div><strong>Total Rebar Length:</strong> ${ETC.round(total_len_ft)} ft</div>
          <div><strong>Approx. Rebar Weight:</strong> ${ETC.round(total_weight_lb)} lb</div>
        </div>
        <hr style="margin:.75rem 0;border:none;border-top:1px solid #e5e7eb" />
        <div class="etc-grid">
          <div><strong>Compressive strength (PSI):</strong> ${psi}</div>
          <div><strong>Recommended use:</strong> ${reco}</div>
        </div>
        <div class="etc-small" style="margin-top:.5rem">
          Rebar figures include edge bars and the configured steel waste %. Values are estimates for planning and do not replace structural design.
        </div>
      </div>`
    );
  }

  $(function(){
    $(document).on('click', '.etc-concrete .etc-calc', function(){
      calc($(this).closest('form'));
    });
  });
})(jQuery);
