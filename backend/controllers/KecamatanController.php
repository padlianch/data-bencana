<?php

namespace backend\controllers;

use common\models\Kecamatan;
use backend\models\KecamatanSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * KecamatanController implements the CRUD actions for Kecamatan model.
 */
class KecamatanController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Kecamatan models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new KecamatanSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->andFilterWhere(['id_prov' => 12, 'id_kab' => 4]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Kecamatan model.
     * @param int $id_prov Id Prov
     * @param int $id_kab Id Kab
     * @param int $id_kec Id Kec
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_prov, $id_kab, $id_kec)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_prov, $id_kab, $id_kec),
        ]);
    }

    /**
     * Creates a new Kecamatan model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Kecamatan();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_prov' => $model->id_prov, 'id_kab' => $model->id_kab, 'id_kec' => $model->id_kec]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Kecamatan model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_prov Id Prov
     * @param int $id_kab Id Kab
     * @param int $id_kec Id Kec
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_prov, $id_kab, $id_kec)
    {
        $model = $this->findModel($id_prov, $id_kab, $id_kec);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_prov' => $model->id_prov, 'id_kab' => $model->id_kab, 'id_kec' => $model->id_kec]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Kecamatan model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_prov Id Prov
     * @param int $id_kab Id Kab
     * @param int $id_kec Id Kec
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_prov, $id_kab, $id_kec)
    {
        $this->findModel($id_prov, $id_kab, $id_kec)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Kecamatan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_prov Id Prov
     * @param int $id_kab Id Kab
     * @param int $id_kec Id Kec
     * @return Kecamatan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_prov, $id_kab, $id_kec)
    {
        if (($model = Kecamatan::findOne(['id_prov' => $id_prov, 'id_kab' => $id_kab, 'id_kec' => $id_kec])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
