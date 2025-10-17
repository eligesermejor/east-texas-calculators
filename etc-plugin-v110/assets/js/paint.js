(function($){
  function calc($form){
    const L = ETC.num($form.find('[name="length"]').val());
    const W = ETC.num($form.find('[name="width"]').val());
    const H = ETC.num($form.find('[name="height"]').val());
    const doors = ETC.num($form.find('[name="doors"]').val());
    const windows = ETC.num($form.find('[name="windows"]').val());
    const coats = Math.max(1, ETC.num($form.find('[name="coats"]').val()));
    const cov = Math.max(1, ETC.num($form.find('[name="coverage"]').val()));
    
    const perimeter = 2*(L+W);
    const doorsArea = doors * 21;
    const windowsArea = windows * 12;
    const wallArea = (perimeter * H) - (doorsArea + windowsArea);
    const totalArea = Math.max(0, wallArea) * coats;

    const gallons = totalArea / cov;
    const gallons_waste = gallons * 1.1;

    $form.find('.etc-result').html(
      `<div class="etc-card">
        <div class="etc-grid">
          <div><strong>Wall Area:</strong> ${ETC.round(wallArea)} ft²</div>
          <div><strong>Total (with coats):</strong> ${ETC.round(totalArea)} ft²</div>
          <div><strong>Gallons Needed:</strong> ${ETC.round(gallons)}</div>
          <div><strong>With 10% Extra:</strong> ${ETC.round(gallons_waste)} gal</div>
        </div>
        <div class="etc-small" style="margin-top:.5rem">Coverage values are estimates and vary by surface texture and product.</div>
      </div>`
    );
  }

  $(function(){
    $(document).on('click', '.etc-paint .etc-calc', function(){
      calc($(this).closest('form'));
    });
  });
})(jQuery);
