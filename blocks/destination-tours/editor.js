( function( wp ) {
  const { registerBlockType } = wp.blocks;
  const { InspectorControls } = wp.blockEditor;
  const { PanelBody, ToggleControl, RangeControl, SelectControl, Spinner, Notice } = wp.components;
  const { useEffect, useState } = wp.element;
  const apiFetch = wp.apiFetch;

  registerBlockType( 'imperatore/destination-tours', {
    edit: ( props ) => {
      const { attributes, setAttributes } = props;
      const { useCurrentTerm, termId, limit } = attributes;

      const [ terms, setTerms ] = useState( [] );
      const [ loading, setLoading ] = useState( true );
      const [ error, setError ] = useState( '' );

      useEffect( () => {
        let isMounted = true;
        setLoading( true );
        apiFetch( { path: '/wp/v2/destination?per_page=100&hide_empty=false' } )
          .then( ( res ) => {
            if ( !isMounted ) return;
            setTerms( Array.isArray(res) ? res : [] );
            setLoading( false );
          } )
          .catch( ( e ) => {
            if ( !isMounted ) return;
            setError( (e && e.message) ? e.message : 'Errore nel caricamento delle regioni.' );
            setLoading( false );
          } );
        return () => { isMounted = false; };
      }, [] );

      const termOptions = [ { label: '— Seleziona —', value: 0 } ].concat(
        terms.map( ( t ) => ( { label: t.name, value: t.id } ) )
      );

      return (
        <>
          <InspectorControls>
            <PanelBody title="Filtro" initialOpen={ true }>
              <ToggleControl
                label="Usa automaticamente la Regione della Destinazione"
                checked={ !!useCurrentTerm }
                onChange={ ( v ) => setAttributes( { useCurrentTerm: !!v } ) }
                help="Se attivo, il blocco usa il termine 'Regioni' assegnato al post Destinazione."
              />

              { !useCurrentTerm && (
                <>
                  { loading && <Spinner /> }
                  { error && <Notice status="warning" isDismissible={ false }>{ error }</Notice> }
                  <SelectControl
                    label="Regione"
                    value={ termId || 0 }
                    options={ termOptions }
                    onChange={ ( v ) => setAttributes( { termId: parseInt(v, 10) || 0 } ) }
                  />
                </>
              ) }

              <RangeControl
                label="Numero di tour"
                value={ limit }
                min={ 1 }
                max={ 48 }
                onChange={ ( v ) => setAttributes( { limit: v } ) }
              />
            </PanelBody>
          </InspectorControls>

          <div className="imp-destination-tours-editor">
            <strong>Tour della destinazione</strong>
            <div className="imp-destination-tours-editor__meta">
              { useCurrentTerm ? (
                <span>Filtro: Regione del post (automatico)</span>
              ) : (
                <span>Filtro: Regione selezionata (ID: { termId || 0 })</span>
              ) }
              <span>·</span>
              <span>Limite: { limit }</span>
            </div>
            <p className="imp-destination-tours-editor__hint">
              In anteprima sul frontend verrà mostrata la griglia dei Tour (come nell’archivio Tour).
            </p>
          </div>
        </>
      );
    },
    save: () => null,
  } );

} )( window.wp );
